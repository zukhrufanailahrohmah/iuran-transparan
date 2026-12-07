<?php

namespace App\Http\Controllers;

use App\Models\CashAppointment;
use App\Models\ContributionType;
use App\Models\Payment;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JadwalTunaiController extends Controller
{
    // Jam layanan bendahara. Ubah angka di sini kalau jamnya berbeda.
    public const JAM_MULAI = 8;            // 08:00
    public const JAM_SELESAI = 20;         // 20:00 (slot terakhir)
    public const MAKS_HARI_KE_DEPAN = 30;  // warga boleh memilih sampai 30 hari ke depan

    /** Daftar jam temu, setiap 30 menit: 08:00, 08:30, ... 20:00. */
    public static function daftarJam(): array
    {
        $jam = [];

        for ($h = self::JAM_MULAI; $h <= self::JAM_SELESAI; $h++) {
            $jam[] = sprintf('%02d:00', $h);

            if ($h < self::JAM_SELESAI) {
                $jam[] = sprintf('%02d:30', $h);
            }
        }

        return $jam;
    }

    // ------------------------------------------------------------------
    // WARGA
    // ------------------------------------------------------------------

    /** Halaman Bayar Cash: form jadwal baru (atau janji yang sedang aktif) dan riwayat janji. */
    public function create(Request $request)
    {
        $resident = Resident::where('user_id', $request->user()->id)->first();
        $periode = now()->format('Y-m');

        $iuranBelum = collect();
        $janjiAktif = null;
        $riwayat = collect();
        $terpakai = [];

        if ($resident) {
            // Iuran bulan ini yang belum lunas dan belum menunggu verifikasi.
            $sudah = Payment::where('resident_id', $resident->id)
                ->where('periode', $periode)
                ->whereIn('status', ['lunas', 'menunggu_verifikasi'])
                ->pluck('contribution_type_id');

            $iuranBelum = ContributionType::aktif()->orderBy('nama')->get()
                ->whereNotIn('id', $sudah->all())
                ->values();

            $janjiAktif = CashAppointment::where('resident_id', $resident->id)
                ->aktif()
                ->orderBy('tanggal')
                ->first();

            $riwayat = CashAppointment::where('resident_id', $resident->id)
                ->latest()
                ->limit(10)
                ->get();

            // Jam yang sudah dipesan warga lain: ['2026-12-08' => ['09:00', '10:30'], ...]
            $terpakai = CashAppointment::aktif()
                ->whereDate('tanggal', '>=', today())
                ->get(['tanggal', 'jam'])
                ->groupBy('tanggal')
                ->map(fn ($kelompok) => $kelompok->pluck('jam')->values())
                ->all();
        }

        return view('jadwal-tunai.create', [
            'resident'    => $resident,
            'periode'     => $periode,
            'iuranBelum'  => $iuranBelum,
            'janjiAktif'  => $janjiAktif,
            'riwayat'     => $riwayat,
            'terpakai'    => $terpakai,
            'jamTersedia' => self::daftarJam(),
            'namaIuran'   => ContributionType::pluck('nama', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $resident = Resident::where('user_id', $request->user()->id)->firstOrFail();

        $data = $request->validate([
            'iuran_ids'   => ['required', 'array', 'min:1'],
            'iuran_ids.*' => ['integer', 'distinct'],
            'tanggal'     => [
                'required', 'date_format:Y-m-d', 'after_or_equal:today',
                'before_or_equal:' . now()->addDays(self::MAKS_HARI_KE_DEPAN)->format('Y-m-d'),
            ],
            'jam'         => ['required', 'in:' . implode(',', self::daftarJam())],
            'catatan'     => ['nullable', 'string', 'max:200'],
        ], [
            'iuran_ids.required'       => 'Pilih minimal satu iuran yang akan dibayar.',
            'iuran_ids.min'            => 'Pilih minimal satu iuran yang akan dibayar.',
            'tanggal.required'         => 'Pilih tanggal bertemu.',
            'tanggal.after_or_equal'   => 'Tanggal tidak boleh sebelum hari ini.',
            'tanggal.before_or_equal'  => 'Tanggal terlalu jauh. Maksimal ' . self::MAKS_HARI_KE_DEPAN . ' hari dari sekarang.',
            'jam.required'             => 'Pilih jam bertemu.',
            'jam.in'                   => 'Jam yang dipilih tidak tersedia.',
            'catatan.max'              => 'Catatan maksimal 200 karakter.',
        ]);

        $periode = now()->format('Y-m');

        $sudah = Payment::where('resident_id', $resident->id)
            ->where('periode', $periode)
            ->whereIn('status', ['lunas', 'menunggu_verifikasi'])
            ->pluck('contribution_type_id');

        $iuran = ContributionType::aktif()
            ->whereIn('id', $data['iuran_ids'])
            ->get()
            ->whereNotIn('id', $sudah->all());

        if ($iuran->count() !== count($data['iuran_ids'])) {
            throw ValidationException::withMessages([
                'iuran_ids' => 'Ada iuran yang sudah dibayar atau tidak tersedia. Muat ulang halaman lalu pilih lagi.',
            ]);
        }

        if (CashAppointment::where('resident_id', $resident->id)->aktif()->exists()) {
            throw ValidationException::withMessages([
                'tanggal' => 'Kamu masih punya jadwal bayar cash yang aktif. Batalkan dulu jika ingin membuat jadwal baru.',
            ]);
        }

        if ($data['tanggal'] === now()->format('Y-m-d') && $data['jam'] <= now()->format('H:i')) {
            throw ValidationException::withMessages([
                'jam' => 'Jam itu sudah lewat. Pilih jam yang lebih akhir.',
            ]);
        }

        $bentrok = CashAppointment::aktif()
            ->whereDate('tanggal', $data['tanggal'])
            ->where('jam', $data['jam'])
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam' => 'Jam itu sudah dipesan warga lain. Pilih jam yang berbeda.',
            ]);
        }

        CashAppointment::create([
            'resident_id' => $resident->id,
            'periode'     => $periode,
            'iuran_ids'   => $iuran->pluck('id')->values()->all(),
            'total'       => $iuran->sum('nominal'),
            'tanggal'     => $data['tanggal'],
            'jam'         => $data['jam'],
            'catatan'     => $data['catatan'] ?? null,
            'status'      => CashAppointment::STATUS_MENUNGGU,
        ]);

        return redirect()->route('jadwal-tunai.create')
            ->with('success', 'Jadwal terkirim. Tunggu persetujuan bendahara ya.');
    }

    public function batal(Request $request, CashAppointment $jadwal)
    {
        $resident = Resident::where('user_id', $request->user()->id)->first();
        abort_unless($resident && $resident->id === $jadwal->resident_id, 403);

        if (! in_array($jadwal->status, [CashAppointment::STATUS_MENUNGGU, CashAppointment::STATUS_DISETUJUI], true)) {
            return back()->with('error', 'Jadwal ini sudah tidak bisa dibatalkan.');
        }

        $jadwal->update(['status' => CashAppointment::STATUS_DIBATALKAN]);

        return back()->with('success', 'Jadwal dibatalkan.');
    }

    // ------------------------------------------------------------------
    // BENDAHARA
    // ------------------------------------------------------------------

    public function index(Request $request)
    {
        $tab = $request->query('tab') === 'riwayat' ? 'riwayat' : 'aktif';

        $query = CashAppointment::with('resident');

        if ($tab === 'aktif') {
            $query->aktif()->orderBy('tanggal')->orderBy('jam');
        } else {
            $query->whereNotIn('status', [CashAppointment::STATUS_MENUNGGU, CashAppointment::STATUS_DISETUJUI])
                ->orderByDesc('tanggal')->orderByDesc('jam');
        }

        return view('jadwal-tunai.index', [
            'tab'            => $tab,
            'jadwal'         => $query->paginate(15)->withQueryString(),
            'jumlahAktif'    => CashAppointment::aktif()->count(),
            'jumlahMenunggu' => CashAppointment::where('status', CashAppointment::STATUS_MENUNGGU)->count(),
            'namaIuran'      => ContributionType::pluck('nama', 'id'),
        ]);
    }

    public function setujui(Request $request, CashAppointment $jadwal)
    {
        if ($jadwal->status !== CashAppointment::STATUS_MENUNGGU) {
            return back()->with('error', 'Hanya jadwal berstatus menunggu yang bisa disetujui.');
        }

        $jadwal->update([
            'status'        => CashAppointment::STATUS_DISETUJUI,
            'diproses_oleh' => $request->user()->id,
            'diproses_pada' => now(),
        ]);

        return back()->with('success', 'Jadwal disetujui.');
    }

    public function tolak(Request $request, CashAppointment $jadwal)
    {
        $data = $request->validate([
            'catatan_bendahara' => ['required', 'string', 'min:3', 'max:200'],
        ], [
            'catatan_bendahara.required' => 'Tulis alasan penolakan.',
            'catatan_bendahara.min'      => 'Alasan penolakan terlalu pendek.',
        ]);

        if (! in_array($jadwal->status, [CashAppointment::STATUS_MENUNGGU, CashAppointment::STATUS_DISETUJUI], true)) {
            return back()->with('error', 'Jadwal ini sudah diproses.');
        }

        $jadwal->update([
            'status'            => CashAppointment::STATUS_DITOLAK,
            'catatan_bendahara' => $data['catatan_bendahara'],
            'diproses_oleh'     => $request->user()->id,
            'diproses_pada'     => now(),
        ]);

        return back()->with('success', 'Jadwal ditolak.');
    }

    /** Uang sudah diterima: catat pembayaran tunai (langsung lunas) untuk tiap iuran dalam jadwal. */
    public function selesai(Request $request, CashAppointment $jadwal)
    {
        if (! in_array($jadwal->status, [CashAppointment::STATUS_MENUNGGU, CashAppointment::STATUS_DISETUJUI], true)) {
            return back()->with('error', 'Jadwal ini sudah diproses.');
        }

        $dicatat = DB::transaction(function () use ($jadwal, $request) {
            $dicatat = 0;

            foreach (ContributionType::whereIn('id', $jadwal->iuran_ids ?? [])->get() as $iuran) {
                $sudahLunas = Payment::where('resident_id', $jadwal->resident_id)
                    ->where('contribution_type_id', $iuran->id)
                    ->where('periode', $jadwal->periode)
                    ->where('status', 'lunas')
                    ->exists();

                if ($sudahLunas) {
                    continue;
                }

                Payment::create([
                    'resident_id'          => $jadwal->resident_id,
                    'contribution_type_id' => $iuran->id,
                    'periode'              => $jadwal->periode,
                    'jumlah'               => $iuran->nominal,
                    'metode'               => 'tunai',
                    'status'               => 'lunas',
                    'diverifikasi_oleh'    => $request->user()->id,
                    'diverifikasi_pada'    => now(),
                    'dibayar_pada'         => now(),
                ]);

                $dicatat++;
            }

            $jadwal->update([
                'status'        => CashAppointment::STATUS_SELESAI,
                'diproses_oleh' => $request->user()->id,
                'diproses_pada' => now(),
            ]);

            return $dicatat;
        });

        return back()->with('success', "Selesai. {$dicatat} pembayaran tunai dicatat lunas.");
    }
}
