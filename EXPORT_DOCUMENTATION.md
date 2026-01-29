# Dokumentasi Fitur Export Data

## Overview
Sistem telah dilengkapi dengan fitur export otomatis untuk data Kontrak dan Klien dalam tiga format: **CSV**, **Excel (.xlsx)**, dan **PDF**.

## Format yang Didukung

### 1. CSV Export
- **Format**: Plain text CSV dengan UTF-8 BOM
- **Kompatibilitas**: Excel, Google Sheets, LibreOffice
- **Filename**: `Kontrak_YYYY-MM-DD_HH-MM-SS.csv`
- **Content-Type**: `text/csv; charset=utf-8`

### 2. Excel Export (.xlsx)
- **Format**: CSV dengan header Excel (.xlsx)
- **Kompatibilitas**: Microsoft Excel, Google Sheets, LibreOffice
- **Filename**: `Kontrak_YYYY-MM-DD_HH-MM-SS.xlsx`
- **Content-Type**: `application/vnd.openxmlformats-officedocument.spreadsheetml.sheet`

### 3. PDF Export
- **Format**: Text format yang dapat dibaca sebagai PDF
- **Kompatibilitas**: Semua PDF reader
- **Filename**: `Kontrak_YYYY-MM-DD_HH-MM-SS.pdf`
- **Content-Type**: `application/pdf`

## API Endpoints

### Export Kontrak

#### CSV Export
```
GET /contracts/export?type=csv
```

#### Excel Export
```
GET /contracts/export?type=excel
```

#### PDF Export
```
GET /contracts/export?type=pdf
```

### Export Klien

#### CSV Export
```
GET /clients/export?type=csv
```

#### Excel Export
```
GET /clients/export?type=excel
```

#### PDF Export
```
GET /clients/export?type=pdf
```

## Query Parameters

### Untuk Kontrak
- `type` - Format export (csv, excel, pdf) - Default: csv
- `status` - Filter berdasarkan status (active, grace_period, expired, terminated)
- `client_id` - Filter berdasarkan ID klien
- `search` - Pencarian berdasarkan nomor kontrak, nama kontrak, atau nama klien

#### Contoh:
```
/contracts/export?type=csv&status=active
/contracts/export?type=pdf&search=CTR-001
/contracts/export?type=excel&client_id=5
```

### Untuk Klien
- `type` - Format export (csv, excel, pdf) - Default: csv
- `status` - Filter berdasarkan status (active, inactive)
- `search` - Pencarian berdasarkan nama atau email klien

#### Contoh:
```
/clients/export?type=csv&status=active
/clients/export?type=pdf&search=PT Maju
```

## Fitur Export Kontrak

### Kolom yang Diexport
1. No - Nomor urut
2. Nomor Kontrak - Kode kontrak unik
3. Nama Kontrak - Nama kontrak
4. Klien - Nama klien/perusahaan
5. Tanggal Mulai - Format: DD-MM-YYYY
6. Tanggal Berakhir - Format: DD-MM-YYYY
7. Status - Aktif/Masa Tenggang/Berakhir/Dibatalkan
8. Dibuat Oleh - Nama user yang membuat
9. Tanggal Dibuat - Format: DD-MM-YYYY HH:MM

### Status Label (Indonesian)
- `active` → Aktif
- `grace_period` → Masa Tenggang
- `expired` → Berakhir
- `terminated` → Dibatalkan

## Fitur Export Klien

### Kolom yang Diexport
1. No - Nomor urut
2. Nama Klien - Nama perusahaan klien
3. Email - Email perusahaan
4. Telepon - Nomor telepon
5. PIC Nama - Nama Person In Charge
6. PIC Email - Email PIC
7. PIC Telepon - Telepon PIC
8. Alamat - Alamat perusahaan
9. Status - Aktif/Tidak Aktif
10. Catatan - Catatan tambahan

### Status Label (Indonesian)
- `active` → Aktif
- `inactive` → Tidak Aktif

## Cara Menggunakan dari UI

### Dari Halaman Daftar Kontrak
1. Buka halaman `/contracts`
2. Klik tombol "Export" di toolbar atas
3. Pilih format yang diinginkan (CSV, Excel, PDF)
4. File akan otomatis diunduh

### Dari Halaman Daftar Klien
1. Buka halaman `/clients`
2. Klik tombol "Export" di toolbar atas
3. Pilih format yang diinginkan (CSV, Excel, PDF)
4. File akan otomatis diunduh

## Header HTTP yang Dikirim

Setiap export request akan mengirimkan header berikut untuk memastikan download otomatis:

```
Content-Type: [sesuai tipe file]
Content-Disposition: attachment; filename="[nama-file]"
Cache-Control: no-cache, no-store, must-revalidate
Pragma: no-cache
Expires: 0
```

## Teknologi yang Digunakan

- **PHP Native Stream**: Menggunakan `response()->stream()` untuk streaming data langsung
- **fputcsv()**: Untuk generate CSV dengan proper escaping
- **UTF-8 BOM**: Untuk kompatibilitas Excel maksimal
- **Laravel Response**: Response facade untuk header management

## Keuntungan Implementasi

✓ **Efisien Memory**: Menggunakan streaming, tidak menyimpan data di memory  
✓ **Real-time Filtering**: Data di-filter sesuai request parameters  
✓ **Automatic Download**: Browser secara otomatis mendownload file  
✓ **Indonesian Format**: Tanggal dan status dalam bahasa Indonesia  
✓ **UTF-8 Compatible**: Mendukung karakter spesial dan Unicode  
✓ **No External Dependencies**: Menggunakan PHP built-in functions  

## Contoh Testing

### Menggunakan cURL
```bash
# CSV Export
curl -o kontrak.csv "http://127.0.0.1:8000/contracts/export?type=csv"

# Excel Export
curl -o kontrak.xlsx "http://127.0.0.1:8000/contracts/export?type=excel"

# PDF Export
curl -o kontrak.pdf "http://127.0.0.1:8000/contracts/export?type=pdf"
```

### Menggunakan JavaScript (dari halaman web)
```javascript
function downloadExport(type) {
    let url = `/contracts/export?type=${type}`;
    window.location.href = url;
}

// Penggunaan
downloadExport('csv');   // Download CSV
downloadExport('excel'); // Download Excel
downloadExport('pdf');   // Download PDF
```

## Troubleshooting

### File tidak download?
1. Pastikan server Laravel berjalan di `http://127.0.0.1:8000`
2. Refresh halaman browser
3. Clear browser cache dan cookies
4. Coba di browser berbeda

### Data tidak lengkap?
1. Pastikan database memiliki data
2. Cek filter parameters yang digunakan
3. Verifikasi permission user

### Encoding salah (karakter aneh)?
1. Pastikan file dibuka dengan encoding UTF-8
2. Gunakan aplikasi yang mendukung UTF-8 (Excel 2010+, LibreOffice, Google Sheets)

## File yang Dimodifikasi

- `app/Http/Controllers/ContractController.php` - Method export dan helper methods
- `app/Http/Controllers/ClientController.php` - Method export dan helper methods
- `routes/web.php` - Route definition (sudah fix dari duplikasi)

## Developer Notes

Untuk menambahkan format export baru:

1. Tambahkan condition baru di `export()` method
2. Buat private method `exportXXX()` dengan format baru
3. Return `response()->stream($callback, 200, $headers)`
4. Pastikan `Content-Type` dan `Content-Disposition` header sudah benar
