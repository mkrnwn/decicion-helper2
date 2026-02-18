# Quick Start Guide - Admin Dashboard

## Langkah-langkah untuk melihat data di Dashboard Admin

### 1. Import Data Demo (Jika belum ada data)

Buka phpMyAdmin atau MySQL command line, lalu import file SQL:

```bash
# Via command line
cd c:\laragon\www\dcchlp\backend
mysql -u root decision_helper_db < demo_data_insert.sql

# Atau via phpMyAdmin:
# 1. Buka http://localhost/phpmyadmin
# 2. Pilih database "decision_helper_db"
# 3. Klik tab "Import"
# 4. Upload file "demo_data_insert.sql"
# 5. Klik "Go"
```

### 2. Akses Dashboard Admin

1. Buka browser: `http://localhost/dcchlp/frontend/admin/dashboard.html`
2. Login dengan akun admin (jika belum login)
3. Dashboard akan otomatis load data

### 3. Fitur Dashboard

**Tab "Data Opsi":**
- Filter berdasarkan kategori (Smartphone/Laptop/Kost)
- Pagination (10/20/50 per halaman)
- Preview gambar produk
- Total counter

**Tab "Kelola Kategori":**
- Lihat semua kategori
- Total opsi per kategori
- Tambah/Hapus kategori

### 4. Troubleshooting

**Jika muncul "Tidak ada data":**
1. Pastikan sudah import `demo_data_insert.sql`
2. Buka browser console (F12) untuk melihat error
3. Periksa apakah Laragon sudah running

**Jika muncul error API:**
1. Tekan F12 untuk buka Developer Console
2. Lihat tab "Console" untuk error details
3. Lihat tab "Network" untuk melihat request yang gagal

**Jika gambar tidak muncul:**
- Gambar akan menampilkan placeholder jika belum ada
- Untuk menambah gambar, gunakan form "Tambah Opsi"

### 5. Menambah Data Baru

Klik tombol **"+ Tambah Opsi"** atau buka:
```
http://localhost/dcchlp/backend/api/admin/test_create_option.html
```

Isi form:
- Kategori (required)
- Nama opsi (required)
- Brand
- Deskripsi
- Spesifikasi
- Upload gambar

### 6. API Endpoints yang Digunakan

Dashboard menggunakan endpoint berikut:
- `GET /api/admin/stats.php` - Statistik dashboard
- `GET /api/admin/get_category_stats.php` - Stats per kategori
- `GET /api/get_categories.php` - List kategori
- `GET /api/admin/get_options_by_category.php` - Data opsi dengan filter

Semua endpoint akan log ke browser console untuk debugging.

### 7. Browser Console

Untuk melihat log API:
1. Tekan F12
2. Klik tab "Console"
3. Lihat log "Fetching:" dan "Response from:"

Ini membantu debugging jika ada masalah koneksi.

---

## Catatan Penting

- Dashboard sekarang **tidak akan menampilkan alert error** yang mengganggu
- Semua error akan di-log ke console
- Jika API gagal, dashboard akan menampilkan pesan yang informatif
- Data akan refresh otomatis setelah add/delete

Selamat menggunakan! 🎉
