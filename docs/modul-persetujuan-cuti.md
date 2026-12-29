# Modul Persetujuan Cuti

## Penanggung Jawab

Indra Prakoso Aji (NIM: L200257277)

## Branch

feature/persetujuan-cuti

## Tujuan

Admin menyetujui atau menolak pengajuan cuti karyawan.

## Alur Proses

1. Karyawan mengajukan cuti, status `Menunggu`
2. Admin membuka daftar pengajuan
3. Admin memilih setujui (`Disetujui`) atau tolak (`Ditolak`)

## Route (khusus admin)

| Method | URL | Fungsi |
| ------ | --- | ------ |
| GET | /admin/cuti | Daftar pengajuan |
| PATCH | /admin/cuti/{leaveRequest}/setujui | Menyetujui |
| PATCH | /admin/cuti/{leaveRequest}/tolak | Menolak |

## Kode Utama

- Controller: `ApprovalController`
- View: `resources/views/admin/cuti/index.blade.php`
- Relasi: pengajuan cuti milik satu user dan satu jenis cuti

## Aturan

- Hanya pengajuan berstatus `Menunggu` yang bisa diproses (selain itu 403)
- Persetujuan dibatalkan jika jumlah hari melebihi sisa cuti
- Catatan admin wajib saat menolak, opsional saat menyetujui (maksimal 500 karakter)

## Sisa Cuti

Sisa = kuota jenis cuti dikurangi total hari yang `Disetujui`, per karyawan, per jenis cuti, per tahun tanggal mulai. Dihitung oleh `User::sisaCuti()`.
