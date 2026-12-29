# Modul Validasi dan Penanganan Error

## Penanggung Jawab

Indra Prakoso Aji (NIM: L200257277). Pada rencana awal, modul ini bagian Moch. Harish Aqsa Tawakal.

## Branch

feature/validasi-cuti-draft

## Tujuan

Mencegah data pengajuan yang salah dan menampilkan pesan yang jelas.

## Validasi Pengajuan (di server, `LeaveRequestController`)

- Jenis cuti, tanggal mulai, tanggal selesai, dan alasan wajib diisi
- Tanggal mulai tidak boleh sebelum hari ini
- Tanggal selesai tidak boleh sebelum tanggal mulai
- Alasan maksimal 500 karakter
- Tanggal tidak boleh bentrok dengan pengajuan `Menunggu` atau `Disetujui`
- Jumlah hari tidak boleh melebihi sisa cuti pada tahun tanggal mulai

## Halaman Error

- `resources/views/errors/403.blade.php`: akses ditolak
- `resources/views/errors/404.blade.php`: halaman tidak ditemukan

## Cara Uji

1. Ajukan cuti melebihi sisa kuota
2. Ajukan dua kali di tanggal yang sama
3. Login karyawan, buka `/admin/karyawan` (403)
4. Buka `/abc` (404)
