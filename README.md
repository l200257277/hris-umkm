# HRIS UMKM: Pengajuan & Persetujuan Cuti

Aplikasi web sederhana untuk mengelola pengajuan cuti karyawan di usaha kecil.
Final Project mata kuliah Pemrograman Web Berbasis Framework (Kelas D).

## Anggota Kelompok

| Nama                      | NIM        |
| ------------------------- | ---------- |
| Indra Prakoso Aji         | L200257277 |
| Moch. Harish Aqsa Tawakal | L200230222 |

## Fitur

**Admin**

- Dashboard ringkasan
- CRUD karyawan (dengan pencarian dan pagination)
- CRUD jenis cuti
- Menyetujui atau menolak pengajuan cuti (cari nama, filter status, pagination)

**Karyawan**

- Dashboard ringkasan
- Membuat, melihat, mengubah, dan menghapus pengajuan cuti
- Validasi tanggal bentrok dan sisa kuota

**Umum**

- Login dan pembatasan akses berdasarkan peran (admin / karyawan)
- Halaman error 403 dan 404

## Teknologi

Laravel 13, Laravel Breeze, Laravel Sanctum, MySQL, Blade, Tailwind CSS, JavaScript, Vite.

## Cara Menjalankan

Kebutuhan: PHP 8.3 atau lebih baru, Composer, Node.js, MySQL (misalnya lewat Laragon).

1. Ambil kode

    ```bash
    git clone https://github.com/l200257277/hris-umkm.git
    cd hris-umkm
    ```

2. Pasang dependency

    ```bash
    composer install
    npm install
    ```

3. Buat file konfigurasi (PowerShell / Command Prompt)

    ```bash
    copy .env.example .env
    php artisan key:generate
    ```

4. Atur database di `.env`, sesuaikan dengan MySQL di komputer masing-masing

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=hris_umkm
    DB_USERNAME=root
    DB_PASSWORD=
    ```

5. Buat tabel dan data contoh

    ```bash
    php artisan migrate --seed
    ```

6. Jalankan aplikasi

    ```bash
    composer run dev
    ```

    Buka http://127.0.0.1:8000

## Akun Demo

Semua akun memakai password `password`. Akun ini hanya untuk demo.

| Peran    | Email              |
| -------- | ------------------ |
| Admin    | admin@hris.test    |
| Karyawan | karyawan@hris.test |

## API

| Method | URL               | Keterangan                                                       |
| ------ | ----------------- | ---------------------------------------------------------------- |
| GET    | `/api/jenis-cuti` | Daftar jenis cuti (`id`, `nama`, `kuota_hari`) dalam format JSON |

Endpoint ini bisa diakses tanpa login dan dipakai form pengajuan cuti untuk menampilkan kuota.

## Aturan Perhitungan

- Jumlah hari cuti dihitung dari hari kalender, termasuk tanggal mulai dan selesai.
- Sisa cuti = kuota jenis cuti dikurangi hari yang sudah disetujui, dihitung per karyawan, per jenis cuti, per tahun.
