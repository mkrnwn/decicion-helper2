# Admin Dashboard API Documentation

## Overview
API endpoints untuk admin dashboard Decision Helper yang mendukung filtering berdasarkan kategori, pagination, dan preview gambar.

## Base URL
```
http://localhost/dcchlp/backend/api/admin/
```

## Authentication
> **Note:** Authentication should be implemented in production. For now, these endpoints are unprotected.

## Endpoints

### 1. Create New Option
Menambahkan opsi baru dengan upload gambar.

**Endpoint:** `POST /create_option.php`

**Content-Type:** `multipart/form-data`

**Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `category_id` | integer | Yes | ID kategori (1=Smartphone, 2=Laptop, 3=Kost) |
| `name` | string | Yes | Nama opsi |
| `brand` | string | No | Brand/merek produk |
| `short_description` | string | No | Deskripsi singkat |
| `description` | text | No | Deskripsi lengkap |
| `specifications` | text | No | Spesifikasi produk |
| `image` | file | No | Gambar utama (JPG, PNG, WebP) |
| `images[]` | file[] | No | Multiple gambar tambahan |

**Example Request (JavaScript):**
```javascript
const formData = new FormData();
formData.append('category_id', 1);
formData.append('name', 'Samsung Galaxy S24 Ultra');
formData.append('brand', 'Samsung');
formData.append('short_description', 'Flagship smartphone dengan kamera 200MP');
formData.append('specifications', 'RAM: 12GB, Storage: 256GB, Battery: 5000mAh');
formData.append('image', fileInput.files[0]);

const response = await fetch('http://localhost/dcchlp/backend/api/admin/create_option.php', {
    method: 'POST',
    body: formData
});

const data = await response.json();
```

**Success Response:**
```json
{
  "success": true,
  "message": "Option created successfully",
  "data": {
    "id": 250,
    "category_id": 1,
    "name": "Samsung Galaxy S24 Ultra",
    "brand": "Samsung",
    "short_description": "Flagship smartphone dengan kamera 200MP",
    "description": null,
    "specifications": "RAM: 12GB, Storage: 256GB, Battery: 5000mAh",
    "image_url": "/uploads/products/product_65c5f1a2b3d4e_1707384226.jpg",
    "created_at": "2026-02-08 16:50:26",
    "category_name": "Smartphone"
  }
}
```

**Error Response:**
```json
{
  "success": false,
  "errors": [
    "Category is required",
    "Name is required"
  ]
}
```

**Validation Rules:**
- `category_id` must be > 0 and exist in database
- `name` cannot be empty
- Image file types: JPG, PNG, WebP only
- Images are stored in `/uploads/products/` directory

**Test Form:**
Buka `http://localhost/dcchlp/backend/api/admin/test_create_option.html` untuk testing.

---

### 2. Get Options by Category
Mengambil data options berdasarkan kategori dengan pagination.

**Endpoint:** `GET /get_options_by_category.php`

**Parameters:**
| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `category_id` | integer | No | 0 | ID kategori (0 = semua kategori) |
| `page` | integer | No | 1 | Nomor halaman |
| `limit` | integer | No | 10 | Jumlah item per halaman (max: 100) |

**Example Request:**
```
GET /get_options_by_category.php?category_id=1&page=1&limit=10
```

**Response Structure:**
```json
{
  "success": true,
  "data": [
    {
      "id": 100,
      "category_id": 1,
      "name": "Samsung Galaxy S24",
      "brand": "Samsung",
      "short_description": "Smartphone Samsung dengan performa tinggi",
      "description": null,
      "specifications": "RAM: 12GB, Storage: 128GB, Battery: 4891mAh",
      "image_url": null,
      "created_at": "2026-02-08 08:00:00",
      "category_name": "Smartphone",
      "primary_image": "/uploads/samsung-s24-front.jpg"
    }
  ],
  "pagination": {
    "current_page": 1,
    "per_page": 10,
    "total_items": 40,
    "total_pages": 4,
    "has_next": true,
    "has_prev": false
  },
  "filter": {
    "category_id": 1,
    "category_name": "Smartphone"
  }
}
```

**SQL Query:**
```sql
SELECT 
    o.id,
    o.category_id,
    o.name,
    o.brand,
    o.short_description,
    o.description,
    o.specifications,
    o.image_url,
    o.created_at,
    c.name as category_name,
    (SELECT image_url FROM option_images WHERE option_id = o.id ORDER BY image_order ASC LIMIT 1) as primary_image
FROM options o
LEFT JOIN categories c ON o.category_id = c.id
WHERE o.category_id = ?
ORDER BY o.id DESC
LIMIT ? OFFSET ?
```

---

### 3. Get Category Statistics
Mengambil statistik untuk setiap kategori.

**Endpoint:** `GET /get_category_stats.php`

**Parameters:** None

**Example Request:**
```
GET /get_category_stats.php
```

**Response Structure:**
```json
{
  "success": true,
  "categories": [
    {
      "id": 1,
      "name": "Smartphone",
      "description": "Kategori untuk smartphone",
      "total_options": 40,
      "total_images": 120
    },
    {
      "id": 2,
      "name": "Laptop Kerja",
      "description": "Kategori untuk laptop",
      "total_options": 37,
      "total_images": 74
    },
    {
      "id": 3,
      "name": "Kost Mahasiswa",
      "description": "Kategori untuk kost mahasiswa",
      "total_options": 50,
      "total_images": 150
    }
  ],
  "totals": {
    "total_categories": 3,
    "total_options": 127,
    "total_images": 344
  }
}
```

**SQL Query:**
```sql
SELECT 
    c.id,
    c.name,
    c.description,
    COUNT(o.id) as total_options,
    COUNT(DISTINCT oi.id) as total_images
FROM categories c
LEFT JOIN options o ON c.id = o.category_id
LEFT JOIN option_images oi ON o.id = oi.option_id
GROUP BY c.id, c.name, c.description
ORDER BY c.id ASC
```

---

## Usage Examples

### JavaScript (Fetch API)

```javascript
// Get smartphones with pagination
async function getSmartphones(page = 1) {
    const response = await fetch(
        `http://localhost/dcchlp/backend/api/admin/get_options_by_category.php?category_id=1&page=${page}&limit=10`
    );
    const data = await response.json();
    
    if (data.success) {
        console.log('Options:', data.data);
        console.log('Total pages:', data.pagination.total_pages);
    }
}

// Get category statistics
async function getCategoryStats() {
    const response = await fetch(
        'http://localhost/dcchlp/backend/api/admin/get_category_stats.php'
    );
    const data = await response.json();
    
    if (data.success) {
        data.categories.forEach(cat => {
            console.log(`${cat.name}: ${cat.total_options} options, ${cat.total_images} images`);
        });
    }
}
```

### jQuery

```javascript
// Get laptops
$.get('http://localhost/dcchlp/backend/api/admin/get_options_by_category.php', {
    category_id: 2,
    page: 1,
    limit: 20
}, function(response) {
    if (response.success) {
        // Display data
        response.data.forEach(option => {
            console.log(option.name, option.brand);
        });
    }
});
```

---

## Error Handling

All endpoints return a consistent error structure:

```json
{
  "success": false,
  "error": "Error message here"
}
```

HTTP Status Codes:
- `200` - Success
- `500` - Server error

---

## Frontend Integration Tips

### 1. Category Filter Dropdown
```html
<select id="categoryFilter">
    <option value="0">Semua Kategori</option>
    <option value="1">Smartphone</option>
    <option value="2">Laptop</option>
    <option value="3">Kost Mahasiswa</option>
</select>
```

### 2. Pagination Controls
```javascript
function renderPagination(pagination) {
    let html = '';
    
    if (pagination.has_prev) {
        html += `<button onclick="loadPage(${pagination.current_page - 1})">Previous</button>`;
    }
    
    html += `<span>Page ${pagination.current_page} of ${pagination.total_pages}</span>`;
    
    if (pagination.has_next) {
        html += `<button onclick="loadPage(${pagination.current_page + 1})">Next</button>`;
    }
    
    return html;
}
```

### 3. Image Display
```javascript
function getImageUrl(option) {
    // Priority: primary_image > image_url > placeholder
    return option.primary_image || option.image_url || '/assets/placeholder.png';
}
```

---

## Performance Notes

1. **Indexing**: Pastikan ada index pada `category_id` di tabel `options` untuk query yang cepat.
2. **Pagination**: Default limit adalah 10, maksimum 100 untuk mencegah overload.
3. **Image Loading**: Primary image diambil dengan subquery yang efisien menggunakan `LIMIT 1`.
4. **Caching**: Pertimbangkan untuk cache response `get_category_stats.php` karena jarang berubah.

---

## Testing

### Test Get Options by Category
```bash
# All categories
curl "http://localhost/dcchlp/backend/api/admin/get_options_by_category.php"

# Smartphones only
curl "http://localhost/dcchlp/backend/api/admin/get_options_by_category.php?category_id=1"

# Page 2 with 20 items
curl "http://localhost/dcchlp/backend/api/admin/get_options_by_category.php?category_id=1&page=2&limit=20"
```

### Test Category Stats
```bash
curl "http://localhost/dcchlp/backend/api/admin/get_category_stats.php"
```
