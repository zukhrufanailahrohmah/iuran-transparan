<?php

namespace App\Http\Requests;

use App\Models\Expense;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form tambah dan ubah pengeluaran.
 * Akses dibatasi di route (middleware peran:bendahara).
 */
class ExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal'    => ['required', 'date', 'before_or_equal:today'],
            'kategori'   => ['required', Rule::in(Expense::KATEGORI)],
            'keterangan' => ['required', 'string', 'max:255'],
            'jumlah'     => ['required', 'integer', 'min:1', 'max:100000000'],
            'nota'       => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required'        => 'Tanggal pengeluaran wajib diisi.',
            'tanggal.date'            => 'Tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
            'kategori.required'       => 'Kategori wajib dipilih.',
            'kategori.in'             => 'Kategori yang dipilih tidak tersedia.',
            'keterangan.required'     => 'Keterangan wajib diisi.',
            'keterangan.max'          => 'Keterangan maksimal 255 karakter.',
            'jumlah.required'         => 'Jumlah pengeluaran wajib diisi.',
            'jumlah.integer'          => 'Jumlah harus berupa bilangan bulat.',
            'jumlah.min'              => 'Jumlah minimal Rp 1.',
            'jumlah.max'              => 'Jumlah terlalu besar.',
            'nota.file'               => 'Nota harus berupa file.',
            'nota.mimes'              => 'Nota harus berformat JPG, PNG, atau PDF.',
            'nota.max'                => 'Ukuran nota maksimal 2 MB.',
        ];
    }
}
