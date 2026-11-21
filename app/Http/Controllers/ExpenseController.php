<?php

namespace App\Http\Controllers;

use App\Http\Requests\BatalkanPengeluaranRequest;
use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manajemen pengeluaran RT (modul Nabila).
 * Pengeluaran tidak dihapus: dibatalkan dengan alasan.
 * Akses bendahara dijaga di routes/nabila.php (middleware peran:bendahara).
 */
class ExpenseController extends Controller
{
    /**
     * Daftar pengeluaran (bendahara) dengan pencarian, filter, dan pagination.
     */
    public function index(Request $request): View
    {
        $request->validate([
            'periode'  => ['nullable', 'date_format:Y-m'],
            'kategori' => ['nullable', Rule::in(Expense::KATEGORI)],
            'status'   => ['nullable', Rule::in([Expense::STATUS_AKTIF, Expense::STATUS_DIBATALKAN])],
        ], $this->pesanFilter());

        $query = Expense::with('pencatat')
            ->cari($request->query('q'))
            ->kategori($request->query('kategori'))
            ->berstatus($request->query('status'))
            ->padaPeriode($request->query('periode'));

        // Total hanya menghitung pengeluaran aktif sesuai filter.
        $total = (clone $query)->aktif()->sum('jumlah');

        $expenses = $query->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pengeluaran.index', compact('expenses', 'total'));
    }

    /**
     * Halaman Kas RT untuk semua pengguna login: pengeluaran aktif beserta nota.
     */
    public function kasRt(Request $request): View
    {
        $request->validate([
            'periode'  => ['nullable', 'date_format:Y-m'],
            'kategori' => ['nullable', Rule::in(Expense::KATEGORI)],
        ], $this->pesanFilter());

        $query = Expense::aktif()
            ->kategori($request->query('kategori'))
            ->padaPeriode($request->query('periode'));

        $total = (clone $query)->sum('jumlah');

        $expenses = $query->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pengeluaran.kas-rt', compact('expenses', 'total'));
    }

    public function create(): View
    {
        return view('pengeluaran.create');
    }

    public function store(ExpenseRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('nota');

        if ($request->hasFile('nota')) {
            $data['nota'] = $request->file('nota')->store('nota-pengeluaran', 'public');
        }

        $expense = Expense::create([
            ...$data,
            'status'       => Expense::STATUS_AKTIF,
            'dicatat_oleh' => $request->user()->id,
        ]);

        return redirect()->route('pengeluaran.show', $expense)
            ->with('sukses', 'Pengeluaran berhasil dicatat.');
    }

    /**
     * Halaman detail: /pengeluaran/{expense}. Terbuka untuk semua pengguna login,
     * tetapi pengeluaran yang dibatalkan hanya terlihat oleh bendahara.
     */
    public function show(Request $request, Expense $expense): View
    {
        abort_if($request->user()->peran !== 'bendahara' && $expense->isDibatalkan(), 404);

        $expense->load(['pencatat', 'pembatal']);

        return view('pengeluaran.show', compact('expense'));
    }

    public function edit(Expense $expense): View|RedirectResponse
    {
        if ($expense->isDibatalkan()) {
            return redirect()->route('pengeluaran.show', $expense)
                ->with('error', 'Pengeluaran yang sudah dibatalkan tidak dapat diubah.');
        }

        return view('pengeluaran.edit', compact('expense'));
    }

    public function update(ExpenseRequest $request, Expense $expense): RedirectResponse
    {
        if ($expense->isDibatalkan()) {
            return back()->with('error', 'Pengeluaran yang sudah dibatalkan tidak dapat diubah.');
        }

        $data = $request->safe()->except('nota');

        if ($request->hasFile('nota')) {
            if ($expense->nota) {
                Storage::disk('public')->delete($expense->nota);
            }
            $data['nota'] = $request->file('nota')->store('nota-pengeluaran', 'public');
        }

        $expense->update($data);

        return redirect()->route('pengeluaran.show', $expense)
            ->with('sukses', 'Pengeluaran berhasil diperbarui.');
    }

    /**
     * Membatalkan pengeluaran dengan alasan. Data dan nota tetap tersimpan.
     */
    public function batalkan(BatalkanPengeluaranRequest $request, Expense $expense): RedirectResponse
    {
        if (! $expense->isAktif()) {
            return back()->with('error', 'Pengeluaran ini sudah dibatalkan.');
        }

        $expense->update([
            'status'             => Expense::STATUS_DIBATALKAN,
            'catatan_pembatalan' => $request->alasan,
            'dibatalkan_oleh'    => $request->user()->id,
            'dibatalkan_pada'    => now(),
        ]);

        return redirect()->route('pengeluaran.show', $expense)
            ->with('sukses', 'Pengeluaran dibatalkan. Datanya tetap tersimpan.');
    }

    private function pesanFilter(): array
    {
        return [
            'periode.date_format' => 'Periode harus berformat tahun-bulan, contoh 2026-10.',
            'kategori.in'         => 'Kategori yang dipilih tidak tersedia.',
            'status.in'           => 'Status yang dipilih tidak tersedia.',
        ];
    }
}
