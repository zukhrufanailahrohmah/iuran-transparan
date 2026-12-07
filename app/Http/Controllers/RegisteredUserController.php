<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * Pendaftaran akun warga.
 *
 * Setiap pendaftar otomatis menjadi warga (peran tidak bisa dipilih lewat form)
 * dan langsung terhubung dengan satu data warga, supaya dashboard, tagihan,
 * dan arisan bisa dipakai sejak login pertama.
 */
class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'alamat'   => ['required', 'string', 'max:150'],
            'no_hp'    => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', 'min:8', Rules\Password::defaults()],
        ], [
            'required'           => ':attribute wajib diisi.',
            'max'                => ':attribute maksimal :max karakter.',
            'no_hp.regex'        => 'Nomor HP harus diawali 08, 62, atau +62 dan hanya berisi angka.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar. Silakan masuk.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min'       => 'Password minimal :min karakter.',
        ], [
            'name'     => 'Nama lengkap',
            'alamat'   => 'Alamat atau blok',
            'no_hp'    => 'Nomor HP',
            'email'    => 'Email',
            'password' => 'Password',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'peran'    => 'warga',
            ]);

            // Kalau bendahara sudah mencatat warga ini (nama dan nomor HP sama) dan
            // belum ada akunnya, sambungkan ke data itu supaya tidak ada data ganda.
            $wargaTercatat = $this->cariWargaBelumPunyaAkun($data['name'], $data['no_hp']);

            if ($wargaTercatat) {
                $wargaTercatat->update(['user_id' => $user->id]);
            } else {
                Resident::create([
                    'user_id'               => $user->id,
                    'nama'                  => $data['name'],
                    'alamat'                => $data['alamat'],
                    'no_hp'                 => $data['no_hp'],
                    'status'                => Resident::STATUS_AKTIF,
                    'ikut_arisan'           => false,
                    'tanggal_mulai_tinggal' => today()->format('Y-m-d'),
                ]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    /** Cari warga tanpa akun dengan nama dan nomor HP yang sama dengan data pendaftar. */
    private function cariWargaBelumPunyaAkun(string $nama, string $noHp): ?Resident
    {
        $nomor = $this->normalisasiHp($noHp);

        return Resident::whereNull('user_id')
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower(trim($nama))])
            ->get()
            ->first(fn (Resident $warga) => $this->normalisasiHp($warga->no_hp) === $nomor);
    }

    /** +62812..., 62812..., dan 0812... dianggap nomor yang sama. */
    private function normalisasiHp(string $nomor): string
    {
        $digit = preg_replace('/\D+/', '', $nomor);

        return str_starts_with($digit, '62') ? '0' . substr($digit, 2) : $digit;
    }
}
