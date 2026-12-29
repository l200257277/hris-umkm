# Modul Tampilan dan Dashboard

## Penanggung Jawab

Indra Prakoso Aji (NIM: L200257277). Pada rencana awal, modul ini bagian Moch. Harish Aqsa Tawakal.

## Branch

feature/dashboard-draft

## Tujuan

Menu dan ringkasan sesuai peran pengguna.

## Menu

| Peran | Menu |
| ----- | ---- |
| admin | Dashboard, Karyawan, Jenis Cuti, Persetujuan Cuti |
| karyawan | Dashboard, Pengajuan Cuti |

## Ringkasan Dashboard

- Admin: jumlah karyawan (semua akun), menunggu persetujuan, disetujui
- Karyawan: pengajuan miliknya yang Menunggu, Disetujui, dan Ditolak

## Kode Utama

- `DashboardController` (method `admin` dan `karyawan`)
- `resources/views/admin/dashboard.blade.php` dan `resources/views/karyawan/dashboard.blade.php`
- `resources/views/layouts/navigation.blade.php`
- Logo: `public/images/logo.png`
- Tampilan memakai Blade dan Tailwind CSS
