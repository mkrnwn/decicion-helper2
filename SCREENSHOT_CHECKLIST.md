# Screenshot Checklist untuk Debugging

Silakan screenshot hal-hal berikut di phpMyAdmin:

## 1. Tabel `options`
**Query:**
```sql
SELECT * FROM options LIMIT 10;
```
**Screenshot:** Tampilkan 10 baris pertama dengan semua kolom

## 2. Total Records
**Query:**
```sql
SELECT 
    (SELECT COUNT(*) FROM options) as total_options,
    (SELECT COUNT(*) FROM categories) as total_categories,
    (SELECT COUNT(*) FROM option_images) as total_images;
```
**Screenshot:** Hasil query ini

## 3. Struktur Tabel `options`
**Di phpMyAdmin:**
- Klik tabel `options`
- Klik tab "Structure"
**Screenshot:** Tampilkan semua kolom dan tipe data

## 4. Sample Data per Kategori
**Query:**
```sql
SELECT 
    c.name as category,
    COUNT(o.id) as total_options
FROM categories c
LEFT JOIN options o ON c.id = o.category_id
GROUP BY c.id, c.name;
```
**Screenshot:** Hasil query ini

## 5. Cek Foreign Key
**Query:**
```sql
SELECT * FROM options WHERE category_id NOT IN (SELECT id FROM categories);
```
**Screenshot:** Jika ada hasil, screenshot. Jika kosong, screenshot "0 rows"

## 6. Sample Options dengan Detail
**Query:**
```sql
SELECT 
    o.id,
    o.name,
    o.brand,
    c.name as category_name,
    o.specifications
FROM options o
LEFT JOIN categories c ON o.category_id = c.id
LIMIT 5;
```
**Screenshot:** Hasil query ini

## 7. Browser Console
**Di browser (dashboard):**
- Tekan F12
- Tab "Console"
**Screenshot:** Semua log dan error yang muncul

## 8. Browser Network Tab
**Di browser (dashboard):**
- Tekan F12
- Tab "Network"
- Filter: XHR
- Refresh halaman
**Screenshot:** Semua request yang muncul (terutama yang merah/error)

---

## Cara Screenshot di phpMyAdmin:

1. Buka: `http://localhost/phpmyadmin`
2. Pilih database: `decision_helper_db`
3. Klik tab "SQL"
4. Copy-paste query di atas
5. Klik "Go"
6. Screenshot hasilnya

## Informasi Tambahan yang Dibutuhkan:

Juga tolong screenshot:
- [ ] Laragon status (Apache & MySQL hijau?)
- [ ] Browser console saat buka dashboard
- [ ] Browser network tab saat buka dashboard
- [ ] Hasil dari: `http://localhost/dcchlp/backend/test_all_endpoints.php`

Kirim semua screenshot ini agar saya bisa lihat masalahnya dengan jelas! 🔍
