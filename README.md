# Web Kuliner — Tembalang Undip

Direktori & katalog kuliner sekitar kampus Tembalang (Semarang), dibangun dengan
CodeIgniter 4. Pengunjung menjelajah tempat makan (peta, jam buka, harga, ulasan),
kontributor mengajukan tempat baru, admin memoderasi, dan pengguna bisa membuat
reservasi dengan pembayaran biaya booking via Midtrans. Notifikasi WhatsApp
otomatis dikirim lewat WAHA di titik-titik penting alur aplikasi.

## Daftar Isi

- [Fitur](#fitur)
- [Tech Stack](#tech-stack)
- [ERD](#erd)
- [Instalasi](#instalasi)
- [Konfigurasi (.env)](#konfigurasi-env)
- [Migration & Seeder](#migration--seeder)
- [Akun Demo](#akun-demo)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Integrasi Eksternal](#integrasi-eksternal)
- [REST API](#rest-api)
- [Struktur Proyek](#struktur-proyek)
- [Keamanan](#keamanan)

## Fitur

- **Auth**: login, register, logout, remember-me (token selector/validator),
  forgot/reset password, verifikasi email opsional, role admin/contributor/pengunjung.
- **CRUD**: kategori (search + pagination), tempat kuliner (multi-foto, tag, jam
  operasional, harga, koordinat, status tutup permanen), review (tambah/edit/hapus
  dalam 24 jam + balasan admin), favorit/bookmark.
- **Pencarian**: autocomplete realtime, filter kategori/kecamatan/rating/harga/jam
  buka, sort rating/populer/terdekat/terbaru.
- **Lokasi**: geocoding otomatis (ketik alamat → lat/lng + kecamatan/kota/provinsi/
  kode pos terisi sendiri) via OpenStreetMap Nominatim, peta Leaflet dengan pin
  draggable di form, embed Google Maps + tombol buka Maps/rute + jarak dari user +
  tempat terdekat di halaman detail.
- **Reservasi & Pembayaran**: booking tempat, checkout Midtrans Snap (sandbox),
  webhook status (pending/success/expired/cancelled), riwayat reservasi & pembayaran.
- **WhatsApp (WAHA)**: notifikasi otomatis saat register, tempat kuliner baru,
  review baru, reset password, reservasi dibuat, dan pembayaran berhasil.
- **REST API**: endpoint publik (kuliner/kategori/review) + terproteksi (user),
  resource controller, JSON konsisten, rate limit 60 req/menit.
- **UI/UX**: Bootstrap 5, dark mode, SweetAlert2 toast, Chart.js (statistik +
  grafik bulanan), notification center (bell + badge unread), loading state form.
- **Dashboard Admin**: total user/kuliner/review/kategori/transaksi, grafik
  registrasi bulanan, top rating, kuliner terfavorit.

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | PHP 8.2+, CodeIgniter 4 |
| Database | MySQL / MariaDB |
| Frontend | Bootstrap 5.3, Bootstrap Icons, Font Awesome 6, SweetAlert2, Chart.js, Leaflet |
| Geocoding | OpenStreetMap Nominatim (gratis, tanpa API key) |
| Payment | Midtrans Snap (Sandbox) |
| WhatsApp | WAHA (WhatsApp HTTP API) |

## Screenshot

> Tambahkan screenshot aplikasi Anda di sini setelah `php spark serve` (mis.
> `docs/screenshots/beranda.png`, `dashboard-admin.png`, `detail-kuliner.png`,
> `checkout-payment.png`) — belum disertakan karena dibuat lewat sesi ini tanpa
> browser untuk mengambil gambar nyata.

## ERD

Diagram lengkap (14 tabel, dikelompokkan per domain, dengan catatan normalisasi
3NF) ada di [`docs/ERD.md`](docs/ERD.md) — otomatis tampil sebagai diagram saat
dibuka di GitHub (mermaid).

## Instalasi

Prasyarat: PHP ≥ 8.2 (ekstensi `intl`, `mbstring`, `mysqli`, `curl`), Composer,
MySQL/MariaDB.

```bash
git clone <url-repo-anda> kuliner-app
cd kuliner-app
composer install
cp .env.example .env
```

Sesuaikan `.env` (lihat [Konfigurasi](#konfigurasi-env)), lalu:

```bash
php spark migrate --all
php spark db:seed DatabaseSeeder
php spark serve
```

Buka `http://localhost:8080`.

## Konfigurasi (.env)

File `.env.example` berisi semua key yang dipakai aplikasi ini, dikelompokkan
per bagian:

| Bagian | Keterangan |
|---|---|
| `database.default.*` | Koneksi MySQL/MariaDB |
| `logger.threshold` | `9` di development supaya link verifikasi email/reset password ikut tercatat di `writable/logs/` selama SMTP belum diisi |
| `email.*` | SMTP untuk verifikasi email & reset password. Kosong = jatuh ke `mail()` lokal (tidak reliable), tapi aplikasi tetap jalan — link tetap bisa diambil dari log |
| `api.key` | Header `X-API-KEY` untuk endpoint tulis REST API. Regenerasi: `php -r "echo bin2hex(random_bytes(24));"` |
| `waha.*` | Server WAHA untuk notifikasi WhatsApp (lihat [WAHA](#waha-whatsapp)) |
| `midtrans.*` | Kredensial Midtrans Sandbox (lihat [Midtrans](#midtrans-payment)) |

Semua integrasi eksternal (email, WAHA, Midtrans) **fail-safe**: jika kredensial
kosong, fitur terkait dilewati dengan pesan yang jelas (atau dicatat ke log),
bukan error 500 — aplikasi tetap bisa dipakai penuh secara lokal tanpa akun
pihak ketiga mana pun.

## Migration & Seeder

```bash
php spark migrate --all        # menjalankan seluruh migration
php spark db:seed DatabaseSeeder
```

Seeder yang dijalankan (lewat `DatabaseSeeder`): `UserSeeder` (admin + contributor
+ pengunjung demo), `CategorySeeder`, `TagSeeder`, `CulinaryPlaceSeeder` (10
tempat kuliner area Tembalang, lengkap kecamatan/jam-buka/harga untuk demo
filter), `CulinaryPlaceTagSeeder`, `ReviewSeeder`.

Untuk reset penuh saat development:

```bash
php spark migrate:rollback --batch 0 && php spark migrate --all && php spark db:seed DatabaseSeeder
```

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@kuliner.com | admin123 |
| Contributor | demo@kuliner.com | demo123 |
| Pengunjung | pengunjung@kuliner.com | demo123 |

## Menjalankan Aplikasi

```bash
php spark serve
```

Dev server berjalan di `http://localhost:8080` (sesuaikan `app.baseURL` di
`.env` jika beda). Untuk deployment produksi, arahkan document root web server
ke folder `public/`.

## Integrasi Eksternal

### Geocoding (OpenStreetMap Nominatim)

Tidak perlu API key. Dipakai di `Places::geocode` (dipanggil dari form
tambah/edit tempat kuliner) — ketik alamat, sistem mengisi otomatis lat/lng,
kecamatan, kota, provinsi, kode pos.

### WAHA (WhatsApp)

1. Jalankan/daftar server WAHA (self-hosted atau cloud), dapatkan URL + API key.
2. Isi di `.env`:
   ```
   waha.url = 'https://your-waha-server.com'
   waha.apiKey = 'xxxx'
   waha.session = 'default'
   ```
3. Trigger otomatis: register, tempat kuliner baru (→ admin), review baru (→
   kontributor pemilik tempat), reset password, reservasi dibuat, pembayaran
   berhasil. Lihat `app/Libraries/WahaService.php`.

Tanpa `waha.url` diisi, setiap panggilan WAHA dicatat ke `writable/logs/`
(`WAHA: not configured...`) alih-alih dikirim atau error.

### Midtrans (Payment)

1. Daftar akun [Sandbox Midtrans](https://dashboard.sandbox.midtrans.com/register).
2. Ambil **Server Key** dan **Client Key** dari Settings → Access Keys.
3. Isi di `.env`:
   ```
   midtrans.serverKey = 'SB-Mid-server-xxxx'
   midtrans.clientKey = 'SB-Mid-client-xxxx'
   midtrans.isProduction = false
   ```
4. Set notification URL di dashboard Midtrans ke:
   `https://domain-anda.com/payment/notification`

Alur: buat reservasi (`/reservations/create/{id_tempat}`) → checkout
(`/payment/checkout/{id_reservasi}`) → Snap popup → webhook
`POST /payment/notification` (signature-verified, HMAC SHA-512) memperbarui
status transaksi (`pending`/`success`/`expired`/`cancelled`) dan reservasi,
lalu mengirim WAHA + notifikasi dashboard saat sukses. Tanpa `midtrans.serverKey`
diisi, halaman checkout menampilkan pesan "belum dikonfigurasi" — reservasi
tetap tersimpan sebagai `pending`.

## REST API

Base URL: `/api`. Response selalu `{ "status": bool, "message": string, "data": ... }`.
`GET` bersifat publik (data katalog); `POST`/`PUT`/`DELETE` butuh header
`X-API-KEY: <api.key dari .env>`. Semua endpoint dibatasi 60 request/menit per IP.

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/kuliner` | List tempat kuliner (filter: `category`, `kecamatan`, `q`, `lat`+`lng`+`radius`) |
| GET | `/api/kuliner/{id\|slug}` | Detail + foto + tag |
| POST | `/api/kuliner` | Tambah tempat kuliner |
| PUT | `/api/kuliner/{id}` | Update tempat kuliner |
| DELETE | `/api/kuliner/{id}` | Hapus tempat kuliner |
| GET | `/api/kategori` | List kategori |
| GET | `/api/kategori/{id\|slug}` | Detail kategori |
| POST/PUT/DELETE | `/api/kategori[/{id}]` | CRUD kategori |
| GET | `/api/review?kuliner_id=` | List review (opsional filter per tempat) |
| GET | `/api/review/{id}` | Detail review |
| POST/PUT/DELETE | `/api/review[/{id}]` | CRUD review |
| GET/POST/PUT/DELETE | `/api/user[/{id}]` | CRUD user — **selalu butuh `X-API-KEY`**, termasuk GET (data lebih sensitif dari katalog publik) |

Contoh:

```bash
curl -X POST https://domain-anda.com/api/kategori \
  -H "Content-Type: application/json" \
  -H "X-API-KEY: <api.key>" \
  -d '{"name":"Street Food"}'
```

## Struktur Proyek

Mengikuti struktur standar CodeIgniter 4:

```
app/
  Controllers/       Controller per fitur (Admin/, Api/ untuk REST, dst.)
  Models/            Satu model per tabel + query builder methods
  Views/             View per fitur, layout/ untuk shared layout, partials/ untuk komponen (mis. notification bell)
  Libraries/         Service kelas pihak ketiga (WahaService, MidtransService)
  Filters/           Middleware (auth, role, apikey, apithrottle, csrf exceptions, remember-me)
  Database/
    Migrations/      Riwayat skema, urut kronologis
    Seeds/           Data dummy
public/
  assets/js/         JS shared (place-geocode.js, app-ui.js — dark mode & toast)
docs/
  ERD.md             Diagram & catatan desain database
```

## Keamanan

- **CSRF** aktif global (dikecualikan hanya untuk `/api/*` yang pakai API key,
  dan `/payment/notification` yang diverifikasi signature Midtrans).
- **XSS**: semua output dinamis di view melalui `esc()`.
- **Password**: `password_hash()` (bcrypt), tidak pernah di-hash ulang jika
  sudah berupa hash.
- **Role checking**: filter `role:admin` / `role:contributor` per rute, admin
  selalu bisa mengakses area contributor.
- **Prepared statements**: seluruh query lewat Query Builder CodeIgniter, tidak
  ada konkatenasi string SQL dari input pengguna.
- **Rate limiting**: 60 request/menit per IP untuk seluruh `/api/*`.
- **Webhook Midtrans** diverifikasi HMAC SHA-512 sebelum status transaksi
  diperbarui — payload dengan signature salah ditolak (403).
# kelompok-pwl-Tembalang_kuliner
