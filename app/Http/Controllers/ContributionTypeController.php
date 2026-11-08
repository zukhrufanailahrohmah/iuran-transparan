<?php

namespace App\Http\Controllers;

use App\Models\ContributionType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manajemen jenis iuran (Fitur 3).
 * Iuran yang tidak dipakai dinonaktifkan, bukan dihapus.
 */
class ContributionTypeController extends Controller
{
    public function index(Request $request): View
    {
        $jenisIuran = ContributionType::berstatus($request->query('status'))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('contribution-types.index', compact('jenisIuran'));
    }

    public function create(): View
    {
        return view('contribution-types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(), $this->pesan(), $this->atribut());

        ContributionType::create($data);

        return redirect()->route('contribution-types.index')
            ->with('sukses', 'Jenis iuran berhasil ditambahkan.');
    }

    public function edit(ContributionType $contributionType): View
    {
        return view('contribution-types.edit', ['jenis' => $contributionType]);
    }

    public function update(Request $request, ContributionType $contributionType): RedirectResponse
    {
        $data = $request->validate($this->aturan($contributionType), $this->pesan(), $this->atribut());

        $contributionType->update($data);

        return redirect()->route('contribution-types.index')
            ->with('sukses', 'Jenis iuran berhasil diperbarui.');
    }

    public function ubahStatus(ContributionType $contributionType): RedirectResponse
    {
        $statusBaru = $contributionType->isAktif()
            ? ContributionType::STATUS_NONAKTIF
            : ContributionType::STATUS_AKTIF;

        $contributionType->update(['status' => $statusBaru]);

        $pesan = $statusBaru === ContributionType::STATUS_AKTIF
            ? "{$contributionType->nama} diaktifkan kembali."
            : "{$contributionType->nama} dinonaktifkan.";

        return back()->with('sukses', $pesan);
    }

    private function aturan(?ContributionType $jenis = null): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('contribution_types', 'nama')->ignore($jenis?->id),
            ],
            'nominal' => ['required', 'integer', 'min:0', 'max:100000000'],
            'periode' => ['required', Rule::in(['bulanan'])],
            'status' => ['required', Rule::in([ContributionType::STATUS_AKTIF, ContributionType::STATUS_NONAKTIF])],
        ];
    }

    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'integer' => ':attribute harus berupa angka bulat, tanpa titik atau koma.',
            'nominal.min' => 'Nominal tidak boleh negatif.',
            'nominal.max' => 'Nominal terlalu besar.',
            'in' => 'Pilihan :attribute tidak valid.',
            'nama.unique' => 'Nama iuran ini sudah ada.',
        ];
    }

    private function atribut(): array
    {
        return [
            'nama' => 'Nama iuran',
            'nominal' => 'Nominal',
            'periode' => 'Periode',
            'status' => 'Status',
        ];
    }
}
