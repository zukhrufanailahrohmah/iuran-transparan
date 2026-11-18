<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manajemen data warga (Fitur 2).
 * Tidak ada method destroy: warga yang pindah dinonaktifkan, bukan dihapus.
 */
class ResidentController extends Controller
{
    /**
     * Daftar warga dengan pencarian, filter status, dan pagination.
     * Modul Acara X: with('user') menghindari N+1 problem.
     */
    public function index(Request $request): View
    {
        $residents = Resident::with('user')
            ->cari($request->query('q'))
            ->berstatus($request->query('status'))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();   // supaya kata kunci tidak hilang saat pindah halaman

        return view('residents.index', compact('residents'));
    }

    public function create(): View
    {
        return view('residents.create', ['users' => $this->daftarAkun()]);
    }

    /**
     * Modul Acara XII: validasi dengan validate().
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(), $this->pesan(), $this->atribut());

        Resident::create($data);

        return redirect()->route('residents.index')
            ->with('sukses', 'Data warga berhasil ditambahkan.');
    }

    public function edit(Resident $resident): View
    {
        return view('residents.edit', [
            'resident' => $resident,
            'users' => $this->daftarAkun(),
        ]);
    }

    public function update(Request $request, Resident $resident): RedirectResponse
    {
        $data = $request->validate($this->aturan($resident), $this->pesan(), $this->atribut());

        $resident->update($data);

        return redirect()->route('residents.index')
            ->with('sukses', 'Data warga berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan warga. Data dan riwayat pembayarannya tetap utuh.
     */
    public function ubahStatus(Resident $resident): RedirectResponse
    {
        $statusBaru = $resident->isAktif() ? Resident::STATUS_NONAKTIF : Resident::STATUS_AKTIF;

        $resident->update(['status' => $statusBaru]);

        $pesan = $statusBaru === Resident::STATUS_AKTIF
            ? "{$resident->nama} diaktifkan kembali."
            : "{$resident->nama} dinonaktifkan. Riwayat pembayarannya tetap tersimpan.";

        return back()->with('sukses', $pesan);
    }

    /**
     * Aturan validasi. Saat mengubah data, unique akun mengabaikan warga yang sedang diubah.
     */
    private function aturan(?Resident $resident = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:150'],
            // Diawali 08, 62, atau +62, lalu 7 sampai 12 angka.
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'tanggal_mulai_tinggal' => ['required', 'date', 'before_or_equal:today'],
            'status' => ['required', Rule::in([Resident::STATUS_AKTIF, Resident::STATUS_NONAKTIF])],
            'user_id' => [
                'nullable',
                'exists:pengguna,id',
                Rule::unique('residents', 'user_id')->ignore($resident?->id),
            ],
        ];
    }

    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'date' => ':attribute harus berupa tanggal yang valid.',
            'before_or_equal' => ':attribute tidak boleh lebih dari hari ini.',
            'in' => 'Pilihan :attribute tidak valid.',
            'no_hp.regex' => 'Nomor HP harus diawali 08, 62, atau +62 dan hanya berisi angka.',
            'user_id.exists' => 'Akun yang dipilih tidak ditemukan.',
            'user_id.unique' => 'Akun ini sudah terhubung dengan warga lain.',
        ];
    }

    private function atribut(): array
    {
        return [
            'nama' => 'Nama',
            'alamat' => 'Alamat atau blok',
            'no_hp' => 'Nomor HP',
            'tanggal_mulai_tinggal' => 'Tanggal mulai tinggal',
            'status' => 'Status',
            'user_id' => 'Akun login',
        ];
    }

    private function daftarAkun()
    {
        return User::orderBy('name')->get(['id', 'name', 'email']);
    }
}
