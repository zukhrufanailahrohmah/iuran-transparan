<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePutaranArisanRequest;
use App\Http\Requests\StoreSetoranTransferRequest;
use App\Http\Requests\StoreSetoranTunaiRequest;
use App\Http\Requests\TolakSetoranRequest;
use App\Models\ArisanPayment;
use App\Models\ArisanRound;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArisanController extends Controller
{
    // ---------------------------------------------------------------
    // Sisi bendahara
    // ---------------------------------------------------------------

    /**
     * Riwayat arisan: daftar putaran, pemenang, dan sisa putaran.
     */
    public function index()
    {
        $putaran = ArisanRound::with('pemenang')
            ->withCount(['payments as setoran_lunas_count' => fn ($q) => $q->where('status', ArisanPayment::STATUS_LUNAS)])
            ->orderByDesc('nomor')
            ->paginate(10);

        $jumlahPeserta = ArisanRound::queryPeserta()->count();
        $sudahMenang = ArisanRound::whereNotNull('pemenang_id')->count();

        return view('arisan.index', [
            'putaran'       => $putaran,
            'jumlahPeserta' => $jumlahPeserta,
            'sudahMenang'   => $sudahMenang,
            'sisaPutaran'   => max($jumlahPeserta - $sudahMenang, 0),
        ]);
    }

    public function create()
    {
        return view('arisan.create', [
            'nomorBerikutnya' => (ArisanRound::max('nomor') ?? 0) + 1,
        ]);
    }

    public function store(StorePutaranArisanRequest $request)
    {
        $round = ArisanRound::create([
            ...$request->validated(),
            'status' => ArisanRound::STATUS_BERJALAN,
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
     * Undian: acak satu pemenang dari peserta yang sudah setor lunas dan belum pernah menang.
     * Satu putaran hanya boleh diundi sekali; hasilnya permanen.
     */
    public function undi(ArisanRound $round)
    {
        $hasil = DB::transaction(function () use ($round) {
            // Ambil ulang putaran di dalam transaksi supaya klik ganda tidak lolos.
            $terkini = ArisanRound::lockForUpdate()->findOrFail($round->id);

            if ($terkini->isSelesai()) {
                return ['error' => 'Putaran ini sudah diundi. Hasil undian tidak bisa diubah.'];
            }

            $kandidat = $terkini->kandidatUndian();
            if ($kandidat->isEmpty()) {
                return ['error' => 'Belum ada peserta yang memenuhi syarat undian (sudah setor lunas dan belum pernah menang).'];
            }

            $pemenang = $kandidat->random();

            $terkini->update([
                'pemenang_id' => $pemenang->id,
                'status'      => ArisanRound::STATUS_SELESAI,
                'diundi_pada' => now(),
            ]);

            return ['pemenang' => $pemenang];
        });

        if (isset($hasil['error'])) {
            return back()->with('error', $hasil['error']);
        }

        return redirect()->route('arisan.show', $round)
            ->with('success', 'Undian selesai. Pemenangnya: ' . $hasil['pemenang']->nama . '.');
    }

    // ---------------------------------------------------------------
    // Sisi warga
    // ---------------------------------------------------------------

    /**
     * Halaman "Arisan Saya".
     */
    public function saya(Request $request)
    {
        $warga = Resident::where('user_id', $request->user()->id)->first();
        $peserta = $warga && $warga->isAktif() && $warga->ikut_arisan;

        $putaranBerjalan = collect();
        $riwayatSetoran = null;
        $kemenangan = collect();

        if ($peserta) {
            $setoranSaya = ArisanPayment::where('resident_id', $warga->id)->get();

            $putaranBerjalan = ArisanRound::where('status', ArisanRound::STATUS_BERJALAN)
                ->orderBy('nomor')
                ->get()
                ->map(function (ArisanRound $round) use ($setoranSaya) {
                    $milik = $setoranSaya->where('arisan_round_id', $round->id);
                    $dipilih = $milik->firstWhere('status', ArisanPayment::STATUS_LUNAS)
                        ?? $milik->firstWhere('status', ArisanPayment::STATUS_MENUNGGU)
                        ?? $milik->sortByDesc('id')->first();

                    return ['round' => $round, 'setoran' => $dipilih];
                });

            $riwayatSetoran = ArisanPayment::with('round')
                ->where('resident_id', $warga->id)
                ->latest()
                ->paginate(10);

            $kemenangan = ArisanRound::where('pemenang_id', $warga->id)->orderBy('nomor')->get();
        }

        return view('arisan.saya', [
            'warga'           => $warga,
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
        $round->load('pemenang');

        return view('arisan.show', [
            'round'      => $round,
            'setoran'    => $round->payments()->with('resident')->orderBy('id')->get(),
            'sudahSetor' => $round->pesertaSudahSetor(),
            'belumSetor' => $round->pesertaBelumSetor(),
            'kandidat'   => $round->kandidatUndian(),
            'bendahara'  => $request->user()->peran === 'bendahara',
        ]);
    }
}
