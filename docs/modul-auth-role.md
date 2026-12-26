# Modul Auth, Role, dan Karyawan

## Penanggung Jawab

Indra Prakoso Aji (NIM: L200257277)

## Branch

feature/auth-role

## Tujuan

Pengguna bisa login, lalu diarahkan ke halaman sesuai perannya.
Admin bisa mengelola data karyawan.

## Peran (Role)

| Role     | Hak akses                             |
| -------- | ------------------------------------- |
| admin    | Dashboard admin, kelola data karyawan |
| karyawan | Dashboard karyawan                    |

## Entitas

Tabel `users` (bawaan Laravel), ditambah kolom:

- role: admin / karyawan
- jabatan
- tanggal_masuk

Relasi: satu user bisa punya banyak pengajuan cuti (leave_requests).

## Rencana CRUD Karyawan (khusus admin)

- Create: menambah karyawan baru
- Read: daftar karyawan, dengan pencarian dan pagination
- Update: mengubah data karyawan
- Delete: menghapus karyawan

## Rencana Teknis

- Autentikasi: Laravel Breeze (Blade)
- Otorisasi: middleware `role`
- Registrasi umum dimatikan; akun dibuat oleh admin
- Seeder: akun contoh admin dan karyawan

## Kriteria Selesai

- [ ] Login dan logout berjalan
- [ ] Admin dan karyawan masuk ke dashboard yang berbeda
- [ ] Karyawan tidak bisa membuka halaman admin
- [ ] CRUD karyawan berjalan dengan validasi input
