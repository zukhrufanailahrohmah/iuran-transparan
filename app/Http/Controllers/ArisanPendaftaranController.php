<?php

namespace App\Http\Controllers;

use App\Http\Requests\DaftarArisanRequest;
use App\Http\Requests\TolakSetoranRequest;
use App\Models\ArisanRegistration;
use App\Models\Resident;
use App\Services\ArisanPeriodeService;

/**
 * Pendaftaran peserta arisan: warga mendaftar, bendahara memverifikasi.
 */
class ArisanPendaftaranController extends Controller
{
    /**
     * Bendahara: daftar pendaftaran pada periode yang berjalan.
     */
    public function index(ArisanPeriodeService $service)
    {
        $periode = $service->aktif();
        $semua = $periode
            ? $periode->registrations()->with('resident')->orderBy('created_at')->get()
            : collect();

        return view('arisan.pendaftaran', [
            'periode'   => $periode,
            'menunggu'  => $semua->where('status', ArisanRegistration::STATUS_MENUNGGU)->values(),
            'disetujui' => $semua->where('status', ArisanRegistration::STATUS_DISETUJUI)->values(),
            'ditolak'   => $semua->where('status', ArisanRegistration::STATUS_DITOLAK)->values(),
        ]);
    }

    /**
     * Warga: mendaftar arisan. Warga yang pernah ditolak boleh mendaftar ulang.
     */
    public function store(DaftarArisanRequest $request, ArisanPeriodeService $service)
    {
        $periode = $service->aktif();
        $warga = Resident::where('user_id', $request->user()->id)->firstOrFail();

        ArisanRegistration::updateOrCreate(
            ['arisan_period_id' => $periode->id, 'resident_id' => $warga->id],
            [
                'status'             => ArisanRegistration::STATUS_MENUNGGU,
                'catatan'            => $request->catatan,
                'catatan_verifikasi' => null,
                'diverifikasi_oleh'  => null,
                'diverifikasi_pada'  => null,
            ]
        );

        return redirect()->route('arisan.saya')
            ->with('success', 'Pendaftaran terkirim. Menunggu verifikasi bendahara.');
    }

    public function setujui(ArisanRegistration $registration)
    {
        if ($registration->status !== ArisanRegistration::STATUS_MENUNGGU) {
            return back()->with('error', 'Pendaftaran ini sudah diproses.');
        }

        if (! $registration->period->isBerjalan()) {
            return back()->with('error', 'Periode arisan ini sudah ditutup.');
        }

        $registration->update([
            'status'            => ArisanRegistration::STATUS_DISETUJUI,
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_pada' => now(),
        ]);

        return back()->with('success', 'Pendaftaran disetujui. Warga ini sekarang menjadi peserta arisan.');
    }

    public function tolak(TolakSetoranRequest $request, ArisanRegistration $registration)
    {
        if ($registration->status !== ArisanRegistration::STATUS_MENUNGGU) {
            return back()->with('error', 'Pendaftaran ini sudah diproses.');
        }

        $registration->update([
            'status'             => ArisanRegistration::STATUS_DITOLAK,
            'catatan_verifikasi' => $request->catatan_verifikasi,
            'diverifikasi_oleh'  => auth()->id(),
            'diverifikasi_pada'  => now(),
        ]);

        return back()->with('success', 'Pendaftaran ditolak.');
    }
}
