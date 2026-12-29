# Modul CRUD Karyawan

## Penanggung Jawab

Indra Prakoso Aji (NIM: L200257277)

## Branch

feature/karyawan

## Tujuan

Admin bisa mengelola data karyawan.

## Alur Kode (Route, Middleware, Controller, View)

1. Route di `routes/web.php` dengan awalan `/admin/karyawan`
2. Middleware `auth` dan `role:admin` membatasi akses
3. `KaryawanController` memproses request
4. View di `resources/views/admin/karyawan/`

## Route

| Method | URL | Fungsi |
| ------ | --- | ------ |
| GET | /admin/karyawan | Daftar karyawan |
| GET | /admin/karyawan/create | Form tambah |
| POST | /admin/karyawan | Simpan data baru |
| GET | /admin/karyawan/{karyawan}/edit | Form ubah |
| PUT | /admin/karyawan/{karyawan} | Simpan perubahan |
| DELETE | /admin/karyawan/{karyawan} | Hapus |

## Fitur

- Pencarian berdasarkan nama atau email
- Pagination 5 data per halaman

## Validasi

- Nama, email, jabatan, tanggal masuk, dan peran wajib diisi
- Email tidak boleh sama dengan akun lain
- Tanggal masuk tidak boleh lewat dari hari ini
- Password wajib saat tambah, boleh dikosongkan saat ubah

## Aturan Keamanan

- Admin tidak bisa mengubah peran akunnya sendiri
- Admin tidak bisa menghapus akunnya sendiri
