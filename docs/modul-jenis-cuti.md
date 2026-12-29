# Modul CRUD Jenis Cuti

## Penanggung Jawab

Indra Prakoso Aji (NIM: L200257277). Pada rencana awal, modul ini bagian Moch. Harish Aqsa Tawakal.

## Branch

feature/jenis-cuti-draft

## Tujuan

Admin mengelola jenis cuti dan kuotanya per tahun.

## Route (khusus admin)

| Method | URL | Fungsi |
| ------ | --- | ------ |
| GET | /admin/jenis-cuti | Daftar (5 per halaman) |
| GET | /admin/jenis-cuti/create | Form tambah |
| POST | /admin/jenis-cuti | Simpan |
| GET | /admin/jenis-cuti/{leaveType}/edit | Form ubah |
| PUT | /admin/jenis-cuti/{leaveType} | Simpan perubahan |
| DELETE | /admin/jenis-cuti/{leaveType} | Hapus |

## Kode Utama

- Tabel `leave_types`: nama, kuota_hari
- Model `LeaveType`, controller `LeaveTypeController`
- View di `resources/views/admin/jenis-cuti/`
- Data contoh: Cuti Tahunan 12, Cuti Sakit 14, Cuti Penting 3

## Aturan

- Nama wajib, maksimal 100 karakter, tidak boleh sama
- Kuota berupa bilangan bulat 1 sampai 365
- Jenis cuti yang sudah dipakai pengajuan tidak bisa dihapus
