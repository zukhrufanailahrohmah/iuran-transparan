# Bagian README: Modul Arisan (Aghni)

> Untuk digabung Naila ke README utama. Bagian "Hasil pengujian" perlu diisi dengan
> screenshot `php artisan test --filter=AghniTest` dari laptop masing-masing.

## Gambaran singkat

- **Periode:** satu periode arisan berlangsung **1 tahun**. Setelah itu periode otomatis ditutup (masuk **Arsip**) dan periode baru dibuka. Peserta mendaftar ulang di periode baru.
- **Pendaftaran:** warga mendaftar lewat halaman **Arisan Saya**; bendahara memverifikasi (setujui atau tolak dengan alasan). Tidak semua warga ikut arisan.
- **Putaran:** di dalam satu periode ada beberapa putaran. Peserta menyetor di setiap putaran, lalu bendahara mengundi pemenangnya dengan **roda putar**.
- **Arsip:** periode yang sudah ditutup tersimpan lengkap (peserta, putaran, pemenang, setoran) dan bisa diunduh sebagai dokumen PDF.

## Fitur per peran

| Peran | Fitur | Alamat |
|---|---|---|
| Bendahara | Periode berjalan, ringkasan, daftar putaran, buka atau tutup periode | `/arisan` |
| Bendahara | Verifikasi pendaftaran peserta | `/arisan/pendaftaran` |
| Bendahara | Buat putaran baru (nomor, tanggal, nominal setoran) | `/arisan/putaran/buat` |
| Bendahara | Catat setoran tunai, setujui atau tolak setoran transfer, putar roda undian | `/arisan/putaran/{round}` |
| Warga | Daftar arisan, upload bukti setoran, riwayat setoran | `/arisan-saya` |
| Semua pengguna login | Detail putaran, daftar yang sudah dan belum setor, pemenang | `/arisan/putaran/{round}` |
| Semua pengguna login | Arsip periode dan unduh dokumen PDF | `/arisan/arsip`, `/arisan/arsip/{period}`, `/arisan/arsip/{period}/pdf` |

## Alur

1. Bendahara membuka periode (tanggal mulai); tanggal selesai otomatis 1 tahun kemudian.
2. Warga mengisi formulir pendaftaran (wajib mencentang pernyataan kesediaan). Status: `menunggu_verifikasi`.
3. Bendahara menyetujui (`disetujui`, warga menjadi peserta) atau menolak dengan alasan (`ditolak`). Warga yang ditolak boleh mendaftar ulang.
4. Bendahara membuat putaran. Peserta menyetor:
   - **Tunai:** dicatat bendahara, langsung `lunas`.
   - **Transfer manual:** warga mengunggah bukti, status `menunggu_verifikasi`; bendahara menyetujui atau menolak (alasan wajib).
5. Bendahara memutar roda undian. Pemenang ditentukan server, tersimpan permanen, dan status putaran menjadi `selesai`.
6. Setelah 1 tahun (atau saat bendahara menutup periode lebih awal), periode masuk arsip dan periode baru dibuka.

## Aturan penting

- **Peserta** adalah warga aktif yang pendaftarannya disetujui pada periode itu.
- **Undian:** yang ikut diundi adalah peserta yang setorannya `lunas` di putaran itu dan **belum pernah menang di periode yang sama**. Pemenang periode lama boleh menang lagi di periode baru.
- Satu putaran hanya bisa diundi sekali; hasil tidak bisa diubah. Pengundian berjalan di dalam transaksi database.
- Satu peserta hanya boleh punya satu setoran `lunas` atau `menunggu_verifikasi` per putaran. Setoran hanya bisa ditambah selama putaran berjalan.
- Nomor putaran unik per periode (periode baru mulai lagi dari 1).
- Pergantian periode terjadi otomatis saat halaman arisan dibuka, atau lewat `php artisan arisan:perbarui-periode` (bisa dijadwalkan harian). Putaran yang belum diundi saat periode ditutup menjadi `selesai` tanpa pemenang.
- Kolom `residents.ikut_arisan` dari modul warga tidak lagi dipakai; status peserta ditentukan oleh pendaftaran.

## Struktur database

**arisan_periods:** `id`, `nama`, `tanggal_mulai`, `tanggal_selesai`, `status` (`berjalan` atau `selesai`), `ditutup_pada`, timestamps.

**arisan_registrations:** `id`, `arisan_period_id` (FK), `resident_id` (FK), `status` (`menunggu_verifikasi`, `disetujui`, `ditolak`), `catatan`, `catatan_verifikasi`, `diverifikasi_oleh` (FK ke `pengguna`), `diverifikasi_pada`, timestamps. Unik per (`arisan_period_id`, `resident_id`).

**arisan_rounds:** `id`, `arisan_period_id` (FK), `nomor`, `tanggal`, `nominal`, `status` (`berjalan` atau `selesai`), `pemenang_id` (FK ke `residents`, boleh kosong), `diundi_pada`, timestamps. Unik per (`arisan_period_id`, `nomor`).

**arisan_payments:** `id`, `arisan_round_id` (FK), `resident_id` (FK), `jumlah`, `metode` (`tunai` atau `transfer_manual`), `status` (sama dengan `payments.status`), `bukti_transfer`, `diverifikasi_oleh`, `diverifikasi_pada`, `catatan_verifikasi`, `dibayar_pada`, timestamps.

Relasi: `ArisanPeriod` has many `ArisanRound` dan `ArisanRegistration`; `ArisanRound` has many `ArisanPayment` dan belongs to `Resident` (pemenang); `ArisanRegistration` dan `ArisanPayment` belongs to `Resident`.

## Data contoh

Jalankan `php artisan db:seed --class=ArisanSeeder` (setelah `ResidentSeeder`). Hasilnya: satu periode lama yang sudah masuk arsip (6 peserta, 3 putaran), dan satu periode berjalan (10 peserta disetujui, 2 menunggu, 1 ditolak, putaran 1 sudah diundi, putaran 2 berjalan). Akun Warga Contoh sengaja belum terdaftar supaya pendaftaran bisa dicoba.

## Hasil pengujian

Jalankan: `php artisan test --filter=AghniTest`

| No | Skenario | Hasil yang diharapkan | Jenis |
|---|---|---|---|
| G1 | Undian dua kali di putaran yang sama | Undian kedua ditolak, pemenang tidak berubah | Tidak valid |
| G2 | Undian putaran berikutnya setelah ada pemenang | Pemenang lama tidak ikut diundi | Valid |
| G3 | Peserta belum setor (atau baru menunggu verifikasi) | Tidak ikut diundi | Valid |
| G4 | Undian tanpa peserta yang memenuhi syarat | Ditolak, putaran tetap berjalan | Tidak valid |
| G5 | Putaran dengan nominal kosong atau negatif | Ditolak, pesan validasi muncul | Tidak valid |
| G6 | Nomor putaran kosong atau kembar di periode yang sama | Ditolak | Tidak valid |
| G7 | Bendahara membuat putaran | Tersimpan di periode berjalan, status berjalan | Valid |
| G8 | Nomor putaran sama di periode yang berbeda | Diperbolehkan | Valid |
| G9 | Setoran tunai, lalu setoran ganda peserta yang sama | Pertama langsung lunas, kedua ditolak | Valid / Tidak valid |
| G10 | Setoran tunai warga yang belum disetujui sebagai peserta | Ditolak | Tidak valid |
| G11 | Warga upload bukti, bendahara menyetujui | Menunggu verifikasi, lalu lunas | Valid |
| G12 | Upload bukti berformat salah | Ditolak, pesan validasi muncul | Tidak valid |
| G13 | Tolak setoran tanpa alasan, lalu dengan alasan | Tanpa alasan ditolak; dengan alasan berstatus ditolak | Tidak valid / Valid |
| G14 | Warga yang belum peserta mengirim setoran | Ditolak | Tidak valid |
| G15 | Setoran baru pada putaran yang sudah selesai | Ditolak | Tidak valid |
| G16 | Warga membuka halaman atau aksi bendahara | Ditolak (403) | Akses |
| G17 | Bendahara membuka Arisan Saya | Ditolak (403) | Akses |
| G18 | Halaman detail putaran | Menampilkan setoran dan pemenang | Valid |
| G19 | Detail putaran yang tidak ada | 404 | Tidak valid |
| G20 | Arisan Saya | Hanya menampilkan setoran milik sendiri | Akses |
| G21 | Warga mendaftar arisan | Status menunggu verifikasi | Valid |
| G22 | Pendaftaran tanpa centang persetujuan | Ditolak, pesan validasi muncul | Tidak valid |
| G23 | Pendaftaran ganda di periode yang sama | Ditolak | Tidak valid |
| G24 | Pendaftaran saat tidak ada periode berjalan | Ditolak | Tidak valid |
| G25 | Bendahara menyetujui pendaftaran | Warga menjadi peserta | Valid |
| G26 | Tolak pendaftaran tanpa alasan, lalu dengan alasan | Tanpa alasan ditolak; dengan alasan berstatus ditolak | Tidak valid / Valid |
| G27 | Warga yang ditolak mendaftar ulang | Kembali menunggu verifikasi | Valid |
| G28 | Warga memverifikasi pendaftaran | Ditolak (403) | Akses |
| G29 | Periode lewat 1 tahun | Ditutup otomatis, periode baru dibuka, putaran tertutup tanpa pemenang | Valid |
| G30 | Perintah `arisan:perbarui-periode` | Periode kedaluwarsa diganti | Valid |
| G31 | Pemenang periode lama di periode baru | Boleh diundi lagi | Valid |
| G32 | Bendahara membuka periode | Berlaku 1 tahun; periode ganda ditolak | Valid / Tidak valid |
| G33 | Tutup periode manual | Masuk arsip dan periode baru dibuka | Valid |
| G34 | Halaman arsip | Hanya periode yang sudah ditutup | Valid |
| G35 | Unduh dokumen arsip | Mengembalikan application/pdf | Tambahan |
| G36 | Roda undian (JSON) | Mengembalikan pemenang dan kandidat; putaran kedua ditolak | Valid / Tidak valid |

Screenshot hasil `php artisan test`: _(tempel di sini)_
