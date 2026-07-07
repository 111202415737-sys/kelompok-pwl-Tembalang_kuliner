# ERD — Web Kuliner

Skema final (14 tabel). Semua tabel dinormalisasi minimal 3NF:
tidak ada atribut berulang (repeating group), setiap kolom non-key bergantung penuh pada primary
key tabelnya (2NF), dan tidak ada dependensi transitif antar kolom non-key (3NF) — misalnya nama
kategori/tag tidak disimpan ulang di `culinary_places`, melainkan direferensikan lewat FK.

```mermaid
erDiagram
    USERS ||--o{ CULINARY_PLACES : "mengelola (kontributor)"
    USERS ||--o{ REVIEWS : menulis
    USERS ||--o{ FAVORITES : menyimpan
    USERS ||--o{ PHOTOS : mengunggah
    USERS ||--o{ NOTIFICATIONS : menerima
    USERS ||--o{ PASSWORD_RESETS : meminta
    USERS ||--o{ REMEMBER_TOKENS : memiliki
    USERS ||--o{ RESERVATIONS : membuat

    CATEGORIES ||--o{ CULINARY_PLACES : mengelompokkan

    CULINARY_PLACES ||--o{ PHOTOS : memiliki
    CULINARY_PLACES ||--o{ REVIEWS : menerima
    CULINARY_PLACES ||--o{ FAVORITES : "difavoritkan di"
    CULINARY_PLACES ||--o{ RESERVATIONS : dipesan
    CULINARY_PLACES ||--o{ CULINARY_PLACE_TAGS : diberi

    TAGS ||--o{ CULINARY_PLACE_TAGS : melabeli

    RESERVATIONS ||--o{ TRANSACTIONS : dibayar

    USERS {
        int id PK
        varchar username UK
        varchar email UK
        varchar phone
        varchar password
        enum role "admin, contributor, pengunjung"
        boolean is_active
        datetime email_verified_at
        varchar email_verify_token
        datetime created_at
        datetime updated_at
    }

    CATEGORIES {
        int id PK
        varchar name
        varchar slug UK
        varchar icon
        text description
    }

    TAGS {
        int id PK
        varchar name UK
        varchar slug UK
    }

    CULINARY_PLACES {
        int id PK
        int user_id FK
        int category_id FK
        varchar name
        varchar slug UK
        text address
        varchar kecamatan
        varchar kota
        varchar provinsi
        varchar kode_pos
        varchar negara
        decimal latitude
        decimal longitude
        varchar maps_link
        varchar phone
        varchar opening_hours
        varchar price_range
        int price_min "parsed dari price_range, utk filter/sort"
        enum status "pending, approved, rejected, closed"
        boolean is_permanently_closed
        decimal average_rating "cache, dihitung dari REVIEWS"
        int total_reviews "cache, dihitung dari REVIEWS"
    }

    CULINARY_PLACE_TAGS {
        int culinary_place_id PK_FK
        int tag_id PK_FK
    }

    PHOTOS {
        int id PK
        int culinary_place_id FK
        int user_id FK
        varchar filename
        varchar caption
        boolean is_primary
    }

    REVIEWS {
        int id PK
        int culinary_place_id FK
        int user_id FK
        int rating "1-5"
        text review_text
        boolean is_approved
        text admin_reply
        datetime admin_reply_at
    }

    FAVORITES {
        int id PK
        int user_id FK
        int culinary_place_id FK
    }

    NOTIFICATIONS {
        int id PK
        int user_id FK
        varchar title
        text message
        enum type "success, danger, info"
        boolean is_read
    }

    PASSWORD_RESETS {
        int id PK
        int user_id FK
        varchar token UK "hashed"
        datetime expires_at
        datetime used_at
    }

    REMEMBER_TOKENS {
        int id PK
        int user_id FK
        varchar selector UK
        varchar hashed_validator
        datetime expires_at
    }

    RESERVATIONS {
        int id PK
        varchar reservation_code UK
        int user_id FK
        int culinary_place_id FK
        date reservation_date
        time reservation_time
        int party_size
        enum status "pending, confirmed, cancelled, completed"
        text notes
    }

    TRANSACTIONS {
        int id PK
        varchar order_id UK
        int reservation_id FK
        decimal amount
        enum status "pending, success, expired, cancelled, failed"
        varchar payment_type
        varchar snap_token
        datetime paid_at
        text raw_payload
    }
```

## Catatan desain & normalisasi

- **`culinary_place_tags`** adalah tabel junction untuk relasi many-to-many antara
  `culinary_places` dan `tags` (satu tempat bisa punya banyak tag, satu tag dipakai banyak
  tempat) — primary key komposit `(culinary_place_id, tag_id)`.
- **`average_rating`** dan **`total_reviews`** di `culinary_places` adalah kolom cache
  (denormalized by design) yang dihitung ulang oleh `CulinaryPlaceModel::updateRating()`
  setiap kali review berubah — dipilih demi performa listing/sorting tanpa `JOIN + AVG()` di
  setiap request, bukan pelanggaran normalisasi karena nilainya turunan, bukan sumber data utama.
- **`kecamatan/kota/provinsi/kode_pos/negara`** disimpan sebagai kolom langsung di
  `culinary_places` (bukan tabel wilayah terpisah) karena nilainya diisi otomatis per-tempat
  dari hasil reverse-geocoding (Nominatim), bukan referensi ke master data wilayah yang perlu
  dijaga konsistensinya sendiri.
- **`remember_tokens`** memakai pola *selector/validator*: `selector` dipakai untuk mencari baris
  (indexable, unique), `hashed_validator` adalah hash dari validator asli — validator asli hanya
  ada di cookie browser, tidak pernah disimpan mentah di DB.
- **`transactions`** hanya berelasi ke `reservations` (bukan langsung ke `users`) karena pemilik
  transaksi selalu diturunkan dari `reservations.user_id` — menyimpan `user_id` juga di
  `transactions` akan jadi dependensi transitif (pelanggaran 3NF).
- Semua foreign key memakai `ON DELETE CASCADE ON UPDATE CASCADE` supaya data anak tidak jadi
  yatim ketika induknya dihapus.

## Riwayat migration

| Migration | Perubahan |
|---|---|
| `2024-01-01-*` | Skema awal: users, categories, tags, culinary_places, culinary_place_tags, photos, reviews, favorites |
| `2026-04-28-204536` | Tambah `maps_link` ke culinary_places |
| `2026-04-29-000001` | Tabel `notifications` |
| `2026-07-07-000001` | Tambah `admin_reply`, `admin_reply_at` ke reviews (Fase 0) |
| `2026-07-07-000002` | Tambah kolom alamat terstruktur ke culinary_places (Fase 1) |
| `2026-07-07-000003` | Tabel `password_resets` (Fase 1, dipakai Fase 2) |
| `2026-07-07-000004` | Tabel `remember_tokens` (Fase 1, dipakai Fase 2) |
| `2026-07-07-000005` | Tabel `reservations` (Fase 1, dipakai Fase 8) |
| `2026-07-07-000006` | Tabel `transactions` (Fase 1, dipakai Fase 8) |
| `2026-07-07-000007` | Tambah `email_verified_at`, `email_verify_token` ke users (Fase 2) |
| `2026-07-07-000008` | Tambah `price_min` ke culinary_places, untuk filter harga (Fase 5) |
| `2026-07-07-000009` | Tambah `phone` ke users, tujuan notifikasi WAHA (Fase 7) |
