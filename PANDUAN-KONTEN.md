# PANDUAN KONTEN — SSST Coffee Website

Panduan buat owner/tim buat ganti link & nambah gambar **tanpa ngerti kode**.
Semua file yang perlu diubah ada di **satu file**: `resources/views/landing.blade.php`.
Cari (Ctrl+F) kata kunci `TODO` — semua titik yang perlu diisi udah ditandai.

---

## 1. GAMBAR — cukup taruh file, tanpa edit kode

Semua foto cukup **copy-paste ke folder** `public/images/...` dengan **nama sesuai aturan**.
Website otomatis mendeteksi file-nya (cek ekstensi jpg, jpeg, png, webp).

### Foto menu (panel foto kiri, muncul saat item diklik)
```
Folder : public/images/menu/
Nama   : nama item, huruf kecil, spasi jadi tanda minus
```
| Item di menu | Nama file |
|---|---|
| Ssst Kopi Susu | `ssst-kopi-susu.jpg` |
| Ssst Kopi BOL:D | `ssst-kopi-bold.jpg` |
| Ssst Kopi Almond | `ssst-kopi-almond.jpg` |

> Aturan nama: huruf kecil semua, spasi → `-`, buang karakter aneh (`:` `&` `.` dll).
> Contoh: "Es Kopi Susu Gula Aren" → `es-kopi-susu-gula-aren.jpg`

### Foto merch
```
Folder : public/images/merch/
Nama   : nama produk di database, aturan sama
```
Contoh: `totebag.jpg`, `tumbler-stainless.jpg`

### Foto galeri
```
Folder : public/images/gallery/
```
Lalu buka `landing.blade.php`, cari `TODO: Ganti setiap div.gallery-item`,
ganti placeholder dengan blok `<img>` yang contohnya sudah ditulis di situ.

### Foto ambience outlet
```
Folder : public/images/outlets/
Nama   : nama outlet → cibeunying.jpg, buah-batu.jpg, margahayu.jpg, pajajaran.jpg
```
Cari `TODO: Ganti div placeholder ini dengan:` di section Lokasi, ikuti contohnya.

### Logo
Sudah dipakai dari `public/images/logo.png`. Tinggal **timpa file** itu kalau mau ganti
(rasio persegi/transparan, putih atau hitam — sesuai brand book).

### Gambar hero (ilustrasi panorama interaktif)
Hero sekarang berupa **satu scene kafe monokrom (line-art)** dengan 6 hotspot interaktif,
bukan deretan gambar terpisah.
```
Doodle asli (sumber)   : public/images/hero/{loc,gallery,story,menu,merch,about}.png
Dipakai di hero        : public/images/hero/line/{loc,gallery,story,menu,merch,about}.png
                          (garis putih transparan — latar putih dibuang agar menyatu dengan scene)
Ruang kafe, counter, lampu, papan menu : SVG inline di resources/views/landing.blade.php
Posisi 6 hotspot       : public/css/landing.css (.scene-zone--loc ... --about)
```
Untuk mengganti gambar, timpa file di folder `public/images/hero/line/` dengan nama yang sama.
Urutan hotspot: Lokasi → Galeri → Cerita → Menu → Merch → About.
Keterangan (label) hanya muncul saat kursor hover / fokus ke gambarnya.

### Background tiap section
```
Folder : public/images/background/
Nama   : Landing.png (hero), Menu.png, Merch.png, IG SSST.png (galeri),
         Cerita.png, Outlet.png, About.png (footer)
```
Background otomatis dipasang `cover` + rata tengah. Section yang memakai
background terang (`Menu.png`, `IG SSST.png`, `Cerita.png`) otomatis bertema terang.

---

## 2. LINK — edit di `landing.blade.php`

### Link GoFood / GrabFood / ShopeeFood
Diisi di database (tabel `outlets`), bukan di file blade. Tiap outlet punya 3 kolom:
`grabfood_url`, `gofood_url`, `shopeefood_url`.

Buka Laragon Terminal, jalankan `php artisan tinker`, lalu tempel contoh ini (ganti nama
outlet dan URL-nya):
```php
App\Models\Outlet::where('name', 'Pajajaran')->update([
    'grabfood_url'   => 'https://food.grab.com/id/id/restaurant/ssst-coffee-pajajaran/...',
    'gofood_url'     => 'https://gofood.co.id/bandung/restaurant/ssst-coffee-pajajaran-...',
    'shopeefood_url' => 'https://shopee.co.id/universal-link/now-food/shop/...',
]);
```

Cara kerja tombol GrabFood / GoFood / ShopeeFood di section Menu:
- Waktu diklik, website cek outlet mana yang **punya URL platform itu** dan **sedang buka**
  (dibaca dari kolom `opening_hours`), lalu pilih yang **terdekat** dari lokasi pengunjung.
- Lokasi pengunjung diminta izin lewat browser. Kalau ditolak / tidak tersedia → langsung
  buka outlet pertama yang sedang buka.
- Kalau **semua outlet sedang tutup**, tetap dibuka outlet terdekat (biar pengunjung bisa
  lihat sendiri status di aplikasi).
- Syarat cek lokasi: website dibuka lewat **HTTPS** (atau `localhost`). Di HTTP biasa browser
  tidak mengizinkan, jadi tombol langsung buka outlet pertama yang sedang buka.
- Jarak dihitung dari kolom `latitude` & `longitude` tiap outlet. Perkiraan koordinat
  ke-4 outlet sudah diisi di seeder — silakan koreksi kalau perlu.
- Link delivery di tiap kartu Lokasi otomatis pakai kolom yang sama, dan hanya muncul
  kalau URL-nya sudah diisi.

### Link Tokopedia per produk merch
Cari: `TODO: ganti href dengan URL Tokopedia` — atau lebih gampang:
isi kolom `tokopedia_url` di tabel `products` (lewat panel admin / database),
website otomatis memakainya.

### Google Maps outlet
Isi kolom `maps_url` di tabel `outlets` (format bebas, link share Google Maps).

---

## 3. DATA (menu, outlet, hotspot, produk)

Pakai tinker dari folder project (Laragon Terminal):
```bash
php artisan tinker
```
Contoh nambah menu baru:
```php
App\Models\MenuItem::create(['category_id' => 1, 'name' => 'Ssst Kopi Hazelnut', 'description' => 'Paduan susu hazelnut dengan espresso.', 'price_ice' => 22, 'sort_order' => 10]);
```
Contoh nambah outlet baru:
```php
App\Models\Outlet::create(['name' => 'Dago', 'address' => 'Jl. Ir. H. Juanda No. 100, Bandung', 'sort_order' => 5]);
```
Setelah itu **hard refresh** browser (Ctrl+F5).

---

## 4. CETAK WARNA & FONT (referensi cepat)

- Hitam `#1d1d1f` · Abu gelap `#48484A` · Abu sedang `#737375` · Abu terang `#9F9FA1` · Abu muda `#CACACC` · Putih `#f5f5f7`
- Judul = Creato Display (ExtraBold/Bold) · Isi = Creato Display (Regular/Medium) · Aksen tulisan tangan = Kopi Susu · Logo/kata kunci = Baligo

---

## 5. COMANDS HARIAN (Laragon Terminal)

```bash
cd C:\laragon\www\ssstcoffee
php artisan serve            # jalankan di http://127.0.0.1:8000
php artisan migrate          # update struktur database
php artisan db:seed --class=SSSTDatabaseSeeder   # isi ulang data awal
```
