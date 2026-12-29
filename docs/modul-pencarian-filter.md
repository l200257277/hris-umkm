# Modul Pencarian dan Filter

## Penanggung Jawab

Indra Prakoso Aji (NIM: L200257277). Pada rencana awal, modul ini bagian Moch. Harish Aqsa Tawakal.

## Branch

Tidak punya branch sendiri. Kodenya dibuat di feature/persetujuan-cuti.

## Tujuan

Admin cepat menemukan pengajuan cuti tertentu.

## Fitur (GET /admin/cuti)

- Cari berdasarkan nama karyawan (`?cari=Budi`)
- Filter status: Menunggu, Disetujui, Ditolak (`?status=Menunggu`)
- Pagination 5 data per halaman, filter tetap terbawa

## Kode Utama

- `ApprovalController@index`: `when()` menambah kondisi hanya jika diisi, `whereHas()` mencari lewat relasi user
- `withQueryString()` mempertahankan filter saat pindah halaman
- View: `resources/views/admin/cuti/index.blade.php`

## Terkait

- Daftar karyawan punya pencarian nama atau email
- Daftar pengajuan karyawan punya filter status
