<?php

namespace App\Http\Controllers;

use App\Http\Requests\BukaPeriodeArisanRequest;
use App\Models\ArisanPeriod;
use App\Models\ArisanRegistration;
use App\Services\ArisanPeriodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Str;

/**
 * Siklus periode (1 tahun) dan arsip periode yang sudah ditutup.
 */
class ArisanPeriodeController extends Controller
{
    /**
     * Bendahara: buka periode pertama (atau periode baru kalau belum ada yang berjalan).
     */
    public function buka(BukaPeriodeArisanRequest $request, ArisanPeriodeService $service)
    {
        $periode = $service->buka(Carbon::parse($request->tanggal_mulai));

        return redirect()->route('arisan.index')
            ->with('success', $periode->nama . ' dibuka. Warga sudah bisa mendaftar.');
    }

    /**
     * Bendahara: tutup periode sekarang (masuk arsip) dan langsung buka periode berikutnya.
     */
    public function tutup(ArisanPeriodeService $service)
    {
        $periode = ArisanPeriod::aktif();

        if (! $periode) {
            return back()->with('error', 'Tidak ada periode yang sedang berjalan.');
        }

        $baru = $service->tutup($periode);

        return redirect()->route('arisan.index')
            ->with('success', $periode->nama . ' ditutup dan masuk arsip. ' . $baru->nama . ' dibuka.');
    }

    /**
     * Arsip: daftar periode yang sudah ditutup.
     */
    public function arsipIndex()
    {
        $periode = ArisanPeriod::where('status', ArisanPeriod::STATUS_SELESAI)
            ->withCount([
                'rounds',
                'registrations as peserta_count' => fn ($q) => $q->where('status', ArisanRegistration::STATUS_DISETUJUI),
            ])
            ->orderByDesc('tanggal_mulai')
            ->paginate(10);

        return view('arisan.arsip.index', compact('periode'));
    }

    /**
     * Arsip: rekap satu periode yang sudah ditutup.
     */
    public function arsipShow(ArisanPeriodeService $service, ArisanPeriod $period)
    {
        abort_if($period->isBerjalan(), 404);

        return view('arisan.arsip.show', [
            'periode' => $period,
        ] + $service->ringkasan($period));
    }

    /**
     * Arsip: dokumen rekap periode dalam bentuk PDF.
     */
    public function arsipPdf(ArisanPeriodeService $service, ArisanPeriod $period)
    {
        abort_if($period->isBerjalan(), 404);

        $nama = 'Arsip-Arisan-' . Str::slug($period->nama) . '.pdf';

        return Pdf::loadView('pdf.arsip-arisan', [
            'periode' => $period,
        ] + $service->ringkasan($period))
            ->setPaper('a4')
            ->download($nama);
    }
}
