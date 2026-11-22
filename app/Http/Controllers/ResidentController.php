<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manajemen data warga.
 * Warga yang pindah dinonaktifkan, bukan dihapus.
 */
class ResidentController extends Controller
{
    public function index(Request $request): View
    {
        $residents = Resident::with('user')
            ->cari($request->query('q'))
            ->berstatus($request->query('status'))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('residents.index', compact('residents'));
    }

    public function create(): View
    {
        return view('residents.create', [
            'users' => $this->daftarAkun(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(
            $this->aturan(),
            $this->pesan(),
            $this->atribut()
        );

        $data['ikut_arisan'] = $request->boolean('ikut_arisan');

        Resident::create($data);

        return redirect()->route('residents.index')
            ->with('sukses', 'Data warga berhasil ditambahkan.');
    }

    public function show(Resident $resident): View
    {
        $resident->load([
            'payments' => function ($query) {
                $query->with('contributionType')
                    ->orderByDesc('created_at');
            },
        ]);

        return view('residents.show', compact('resident'));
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
        $data = $request->validate(
            $this->aturan($resident),
            $this->pesan(),
            $this->atribut()
        );

        $data['ikut_arisan'] = $request->boolean('ikut_arisan');

        $resident->update($data);

        return redirect()->route('residents.index')
            ->with('sukses', 'Data warga berhasil diperbarui.');
    }

    public function ubahStatus(Resident $resident): RedirectResponse
    {
        $statusBaru = $resident->isAktif()
            ? Resident::STATUS_NONAKTIF
            : Resident::STATUS_AKTIF;

        $resident->update(['status' => $statusBaru]);

        $pesan = $statusBaru === Resident::STATUS_AKTIF
            ? "{$resident->nama} diaktifkan kembali."
            : "{$resident->nama} dinonaktifkan. Riwayat pembayarannya tetap tersimpan.";

        return back()->with('sukses', $pesan);
    }

    private function aturan(?Resident $resident = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'tanggal_mulai_tinggal' => ['required', 'date', 'before_or_equal:today'],
            'status' => [
                'required',
                Rule::in([
                    Resident::STATUS_AKTIF,
                    Resident::STATUS_NONAKTIF,
                ]),
            ],
            'ikut_arisan' => ['sometimes', 'boolean'],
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
            'ikut_arisan' => 'Keikutsertaan arisan',
            'user_id' => 'Akun login',
        ];
    }

    private function daftarAkun()
    {
        return User::orderBy('name')->get(['id', 'name', 'email']);
    }
}
