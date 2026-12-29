# Modul CRUD Pengajuan Cuti

## Penanggung Jawab

Indra Prakoso Aji (NIM: L200257277). Pada rencana awal, modul ini bagian Moch. Harish Aqsa Tawakal.

## Branch

feature/pengajuan-cuti-draft

## Tujuan

Karyawan membuat dan mengelola pengajuan cutinya sendiri.

## Route (khusus karyawan)

| Method | URL | Fungsi |
| ------ | --- | ------ |
| GET | /karyawan/cuti | Daftar pengajuan dan sisa cuti |
| GET | /karyawan/cuti/create | Form pengajuan |
| POST | /karyawan/cuti | Kirim |
| GET | /karyawan/cuti/{leaveRequest}/edit | Form ubah |
| PUT | /karyawan/cuti/{leaveRequest} | Simpan perubahan |
| DELETE | /karyawan/cuti/{leaveRequest} | Batalkan |

## Kode Utama

- Tabel `leave_requests`, berelasi ke `users` dan `leave_types`
- Model `LeaveRequest`, controller `LeaveRequestController`
- View di `resources/views/karyawan/cuti/`

## Aturan

- Status awal `Menunggu`
- Jumlah hari dihitung dari hari kalender, termasuk tanggal mulai dan selesai
- Hanya pemilik yang bisa mengubah atau membatalkan, selama status `Menunggu`
