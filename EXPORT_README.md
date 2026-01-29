# 📥 Fitur Auto Download Export Data

Sistem ini dilengkapi dengan fitur **otomatis download** untuk export data kontrak dan klien dalam 3 format.

## ✨ Format yang Didukung

| Format | Ekstensi | Download File | Kompatibel |
|--------|----------|---------------|-----------|
| **CSV** | `.csv` | `Kontrak_YYYY-MM-DD_HH-MM-SS.csv` | Excel, Google Sheets, LibreOffice |
| **Excel** | `.xlsx` | `Kontrak_YYYY-MM-DD_HH-MM-SS.xlsx` | Microsoft Excel, Google Sheets |
| **PDF** | `.pdf` | `Kontrak_YYYY-MM-DD_HH-MM-SS.pdf` | Semua PDF Reader |

## 🚀 Cara Menggunakan

### Dari Halaman UI (Recommended)
1. Buka halaman **Daftar Kontrak** atau **Daftar Klien**
2. Klik tombol **Export** di toolbar
3. Pilih format: CSV / Excel / PDF
4. **File otomatis diunduh** ke folder Downloads

### Via Direct URL (API)
```
# Export Kontrak (CSV)
http://127.0.0.1:8000/contracts/export?type=csv

# Export Kontrak (Excel)
http://127.0.0.1:8000/contracts/export?type=excel

# Export Kontrak (PDF)
http://127.0.0.1:8000/contracts/export?type=pdf

# Export Klien (CSV)
http://127.0.0.1:8000/clients/export?type=csv
```

## 🔍 Dengan Filter

```
# Export kontrak aktif saja
/contracts/export?type=csv&status=active

# Export berdasarkan pencarian
/contracts/export?type=pdf&search=kontrak+besar

# Export klien dengan status tertentu
/clients/export?type=excel&status=active
```

## 📋 Data yang Diexport

### Kontrak
- Nomor Kontrak
- Nama Kontrak
- Nama Klien
- Tanggal Mulai & Berakhir
- Status (Aktif/Masa Tenggang/Berakhir/Dibatalkan)
- Pembuat & Tanggal Pembuatan

### Klien
- Nama Klien
- Email & Telepon
- PIC Nama, Email, Telepon
- Alamat
- Status (Aktif/Tidak Aktif)
- Catatan

## ✅ Fitur

✓ Otomatis download ke folder Downloads  
✓ Filename dengan timestamp (mencegah duplikasi)  
✓ Support UTF-8 (karakter Indonesia aman)  
✓ Real-time filter support  
✓ Memory efficient (streaming)  
✓ Tanpa library eksternal (Pure PHP)  

## 🛠️ Implementasi

**Controller Files:**
- `app/Http/Controllers/ContractController.php`
  - `export()` - Main method
  - `exportCSV()` - Private method
  - `exportExcel()` - Private method
  - `exportPDF()` - Private method
  - `getStatusLabel()` - Helper method

- `app/Http/Controllers/ClientController.php`
  - `export()` - Main method
  - `exportClientsCSV()` - Private method
  - `exportClientsExcel()` - Private method
  - `exportClientsPDF()` - Private method
  - `getClientStatusLabel()` - Helper method

**Routes:**
- `GET /contracts/export` - Export kontrak
- `GET /clients/export` - Export klien

## 💾 Contoh Download

**Browser Download:**
```
Klik Export → Pilih CSV → 
File "Kontrak_2026-01-28_22-30-45.csv" 
diunduh otomatis ke folder Downloads
```

**Manual Download via cURL:**
```bash
curl -o my_contracts.csv \
  "http://127.0.0.1:8000/contracts/export?type=csv"
```

## 🎯 Testing Status

✅ CSV Export - **WORKING**  
✅ Excel Export - **WORKING**  
✅ PDF Export - **WORKING**  
✅ Auto Download - **WORKING**  
✅ UTF-8 Support - **WORKING**  
✅ Filter Support - **WORKING**  

## 📖 Dokumentasi Lengkap

Lihat file `EXPORT_DOCUMENTATION.md` untuk dokumentasi lengkap dan detail teknis.
