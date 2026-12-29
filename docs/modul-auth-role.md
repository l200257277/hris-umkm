# Modul Auth dan Role

## Penanggung Jawab

Indra Prakoso Aji (NIM: L200257277)

## Branch

feature/auth-role

## Tujuan

Pengguna bisa login, lalu diarahkan ke halaman sesuai perannya.

## Peran (Role)

| Role     | Hak akses                     |
| -------- | ----------------------------- |
| admin    | Halaman berawalan `/admin`    |
| karyawan | Halaman berawalan `/karyawan` |

## Entitas

Tabel `users` (bawaan Laravel), ditambah kolom:

- role: admin / karyawan
- jabatan
- tanggal_masuk

Relasi: satu user bisa punya banyak pengajuan cuti (leave_requests).

## Teknis

- Autentikasi: Laravel Breeze (Blade)
- Otorisasi: middleware `role` (`RoleMiddleware`)
- Registrasi umum dimatikan; akun dibuat oleh admin lewat [modul karyawan](modul-karyawan.md)
- Seeder: akun contoh admin dan karyawan

## Cara Uji

- Login dan logout berjalan
- Admin dan karyawan masuk ke dashboard yang berbeda
- Karyawan tidak bisa membuka halaman admin
