# Modul API Jenis Cuti

## Penanggung Jawab

Indra Prakoso Aji (NIM: L200257277)

## Branch

feature/api-jenis-cuti

## Tujuan

Menyediakan data jenis cuti dalam format JSON, dipakai form pengajuan untuk menampilkan kuota.

## Endpoint

| Method | URL | Akses |
| ------ | --- | ----- |
| GET | /api/jenis-cuti | Publik (tanpa login) |

## Contoh Response

```json
[
  { "id": 1, "nama": "Cuti Tahunan", "kuota_hari": 12 }
]
```

## Kode Utama

- Route: `routes/api.php`
- Controller: `Api\LeaveTypeController`
- Pemakai: `resources/views/karyawan/cuti/_form.blade.php` (JavaScript `fetch`)

## Cara Uji

1. Buka `http://127.0.0.1:8000/api/jenis-cuti`
2. Buka form Ajukan Cuti, ganti jenis cuti, teks kuota ikut berubah
