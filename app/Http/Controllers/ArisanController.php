<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePutaranArisanRequest;
use App\Http\Requests\StoreSetoranTransferRequest;
use App\Http\Requests\StoreSetoranTunaiRequest;
use App\Http\Requests\TolakSetoranRequest;
use App\Models\ArisanPayment;
use App\Models\ArisanRegistration;
use App\Models\ArisanRound;
use App\Models\Resident;
use App\Services\ArisanPeriodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArisanController extends Controller
{
    // ---------------------------------------------------------------
    // Sisi bendahara
    // ---------------------------------------------------------------

    /**
     * Halaman utama arisan: periode berjalan, ringkasan, dan daftar putaran.
     */
    public function index(ArisanPeriodeService $service)
    {
        $periode = $service->aktif();

        $data = ['periode' => $periode];

        if ($periode) {
            $jumlahPeserta = $periode->queryPeserta()->count();
            $sudahMenang = $periode->rounds()->whereNotNull('pemenang_id')->count();

            $data += [
                'putaran' => $periode->rounds()
                    ->with('pemenang')
                    ->withCount(['payments as setoran_lunas_count' => fn ($q) => $q->where('status', ArisanPayment::STATUS_LUNAS)])
                    ->orderByDesc('nomor')
                    ->paginate(10),
                'jumlahPeserta'  => $jumlahPeserta,
                'jumlahMenunggu' => $periode->registrations()->where('status', ArisanRegistration::STATUS_MENUNGGU)->count(),
                'sudahMenang'    => $sudahMenang,
                'sisaPutaran'    => max($jumlahPeserta - $sudahMenang, 0),
                'sisaHari'       => (int) round(today()->diffInDays($periode->tanggal_selesai, false)),
            ];
        }

        return view('arisan.index', $data);
    }

    public function create(ArisanPeriodeService $service)
    {
        $periode = $service->aktif();

        if (! $periode) {
            return redirect()->route('arisan.index')
                ->with('error', 'Buka periode arisan dulu sebelum membuat putaran.');
        }

        return view('arisan.create', [
            'periode'         => $periode,
            'nomorBerikutnya' => ($periode->rounds()->max('nomor') ?? 0) + 1,
        ]);
    }

    public function store(StorePutaranArisanRequest $request, ArisanPeriodeService $service)
    {
        $round = ArisanRound::create([
            ...$request->validated(),
            'arisan_period_id' => $service->aktif()->id,
            'status'           => ArisanRound::STATUS_BERJALAN,
        ]);

        return redirect()->route('arisan.show', $round)
            ->with('success', 'Putaran arisan dibuat.');
    }

    /**
     * Setoran tunai: dicatat bendahara, langsung lunas.
     */
    public function storeTunai(StoreSetoranTunaiRequest $request, ArisanRound $round)
    {
        ArisanPayment::create([
            'arisan_round_id'   => $round->id,
            'resident_id'       => $request->resident_id,
            'jumlah'            => $round->nominal,
            'metode'            => 'tunai',
            'status'            => ArisanPayment::STATUS_LUNAS,
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_pada' => now(),
            'dibayar_pada'      => now(),
        ]);

        return redirect()->route('arisan.show', $round)
            ->with('success', 'Setoran tunai tercatat dan langsung lunas.');
    }

    public function setujui(ArisanPayment $payment)
    {
        if ($payment->status !== ArisanPayment::STATUS_MENUNGGU) {
            return back()->with('error', 'Setoran ini sudah diproses.');
        }

        if (! $payment->round->isBerjalan()) {
            return back()->with('error', 'Putaran ini sudah selesai diundi.');
        }

        $payment->update([
            'status'            => ArisanPayment::STATUS_LUNAS,
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_pada' => now(),
        ]);

        return back()->with('success', 'Setoran disetujui dan berstatus lunas.');
    }

    public function tolak(TolakSetoranRequest $request, ArisanPayment $payment)
    {
        if ($payment->status !== ArisanPayment::STATUS_MENUNGGU) {
            return back()->with('error', 'Setoran ini sudah diproses.');
        }

        $payment->update([
            'status'             => ArisanPayment::STATUS_DITOLAK,
            'catatan_verifikasi' => $request->catatan_verifikasi,
            'diverifikasi_oleh'  => auth()->id(),
            'diverifikasi_pada'  => now(),
        ]);

        return back()->with('success', 'Setoran ditolak.');
    }

    /**
     * Undian: acak satu pemenang dari peserta yang sudah setor lunas dan belum pernah menang
     * di periode ini. Satu putaran hanya boleh diundi sekali; hasilnya permanen.
     *
     * Dipanggil lewat roda putar (JSON). Server yang menentukan pemenang, roda hanya animasi.
     */
    public function undi(Request $request, ArisanRound $round)
    {
        $hasil = DB::transaction(function () use ($round) {
            // Ambil ulang putaran di dalam transaksi supaya klik ganda tidak lolos.
            $terkini = ArisanRound::lockForUpdate()->findOrFail($round->id);

            if ($terkini->isSelesai()) {
                return ['error' => 'Putaran ini sudah diundi. Hasil undian tidak bisa diubah.'];
            }

            $kandidat = $terkini->kandidatUndian();
            if ($kandidat->isEmpty()) {
                return ['error' => 'Belum ada peserta yang memenuhi syarat undian (sudah setor lunas dan belum pernah menang di periode ini).'];
            }

            $pemenang = $kandidat->random();

            $terkini->update([
                'pemenang_id' => $pemenang->id,
                'status'      => ArisanRound::STATUS_SELESAI,
                'diundi_pada' => now(),
            ]);

            return ['pemenang' => $pemenang, 'kandidat' => $kandidat];
        });

        if (isset($hasil['error'])) {
            return $request->expectsJson()
                ? response()->json(['pesan' => $hasil['error']], 422)
                : back()->with('error', $hasil['error']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'pesan'    => 'Undian selesai.',
                'pemenang' => ['id' => $hasil['pemenang']->id, 'nama' => $hasil['pemenang']->nama],
                'kandidat' => $hasil['kandidat']->map(fn (Resident $r) => ['id' => $r->id, 'nama' => $r->nama])->values(),
            ]);
        }

        return redirect()->route('arisan.show', $round)
            ->with('success', 'Undian selesai. Pemenangnya: ' . $hasil['pemenang']->nama . '.');
    }

    // ---------------------------------------------------------------
    // Sisi warga
    // ---------------------------------------------------------------

    /**
     * Halaman "Arisan Saya": status pendaftaran, setoran putaran berjalan, dan riwayat.
     */
    public function saya(Request $request, ArisanPeriodeService $service)
    {
        $periode = $service->aktif();
        $warga = Resident::where('user_id', $request->user()->id)->first();

        $pendaftaran = ($periode && $warga)
            ? ArisanRegistration::where('arisan_period_id', $periode->id)->where('resident_id', $warga->id)->first()
            : null;

        $peserta = $warga && $warga->isAktif()
            && $pendaftaran && $pendaftaran->status === ArisanRegistration::STATUS_DISETUJUI;

        $putaranBerjalan = collect();
        $riwayatSetoran = null;
        $kemenangan = collect();

        if ($peserta) {
            $setoranSaya = ArisanPayment::where('resident_id', $warga->id)->get();

            $putaranBerjalan = $periode->rounds()
                ->where('status', ArisanRound::STATUS_BERJALAN)
                ->orderBy('nomor')
                ->get()
                ->map(function (ArisanRound $round) use ($setoranSaya) {
                    $milik = $setoranSaya->where('arisan_round_id', $round->id);
                    $dipilih = $milik->firstWhere('status', ArisanPayment::STATUS_LUNAS)
                        ?? $milik->firstWhere('status', ArisanPayment::STATUS_MENUNGGU)
                        ?? $milik->sortByDesc('id')->first();

                    return ['round' => $round, 'setoran' => $dipilih];
                });

            $kemenangan = $periode->rounds()->where('pemenang_id', $warga->id)->orderBy('nomor')->get();
        }

        if ($warga) {
            $riwayatSetoran = ArisanPayment::with('round.period')
                ->where('resident_id', $warga->id)
                ->latest()
                ->paginate(10);
        }

        return view('arisan.saya', [
            'periode'         => $periode,
            'warga'           => $warga,
            'pendaftaran'     => $pendaftaran,
            'peserta'         => $peserta,
            'putaranBerjalan' => $putaranBerjalan,
            'riwayatSetoran'  => $riwayatSetoran,
            'kemenangan'      => $kemenangan,
        ]);
    }

    public function storeTransfer(StoreSetoranTransferRequest $request, ArisanRound $round)
    {
        $warga = Resident::where('user_id', $request->user()->id)->firstOrFail();
        $path = $request->file('bukti_transfer')->store('bukti-arisan', 'public');

        ArisanPayment::create([
            'arisan_round_id' => $round->id,
            'resident_id'     => $warga->id,
            'jumlah'          => $round->nominal,
            'metode'          => 'transfer_manual',
            'status'          => ArisanPayment::STATUS_MENUNGGU,
            'bukti_transfer'  => $path,
            'dibayar_pada'    => now(),
        ]);

        return redirect()->route('arisan.saya')
            ->with('success', 'Bukti terkirim. Menunggu verifikasi bendahara.');
    }

    // ---------------------------------------------------------------
    // Halaman detail (bendahara dan warga)
    // ---------------------------------------------------------------

    /**
     * /arisan/putaran/{round}: detail putaran, daftar setoran, dan pemenang.
     */
    public function show(Request $request, ArisanRound $round)
    {
        $round->load(['pemenang', 'period']);

        $kandidat = $round->isBerjalan() ? $round->kandidatUndian() : collect();

        return view('arisan.show', [
            'round'        => $round,
            'setoran'      => $round->payments()->with('resident')->orderBy('id')->get(),
            'sudahSetor'   => $round->pesertaSudahSetor(),
            'belumSetor'   => $round->pesertaBelumSetor(),
            'kandidat'     => $kandidat,
            'kandidatData' => $kandidat->map(fn (Resident $r) => ['id' => $r->id, 'nama' => $r->nama])->values(),
            'bendahara'    => $request->user()->peran === 'bendahara',
        ]);
    }
}
