# PANDUAN KONTEN — SSST Coffee Website

Panduan buat owner/tim buat ganti link, nambah gambar, dan update konten **tanpa ngerti kode**.
Halaman utama ada di `resources/views/landing.blade.php`; data menu/outlet/produk di database.
Gambar cukup ditaruh di folder `public/images/...` (lihat aturan nama di bawah).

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

### Galeri / Event IG (carousel)
Galeri khusus menampilkan **event-event dari Instagram**, dikelola sepenuhnya lewat
panel admin → **Event IG** (tidak perlu akses folder kode/terminal):

1. Buka admin → Event IG → **Tambah event**.
2. Isi **Nama event**, **Tanggal event**, **Link post Instagram** (opsional; salin dari IG
   lewat *Bagikan → Salin tautan*), lalu **pilih foto** dari HP/laptop (JPG/PNG/WebP, maks. 4 MB).
3. Centang **Tampilkan di website** lalu Simpan. Foto otomatis dikompres & disimpan di
   `public/images/ig-events/`.

Event dengan tanggal terbaru otomatis muncul di depan. Kalau link post kosong, kartu
mengarah ke profil `@ssstcoffee`. Event yang disembunyikan tidak muncul. Kartu ajakan
event WhatsApp selalu jadi slide terakhir. Jumlah slide per layar: 1 (HP),
2 (tablet ≥700px), 3 (desktop ≥1100px). Belum ada event → tampil placeholder "Event menyusul".

### Foto ambience outlet
```
Folder : public/images/outlets/
Nama   : nama outlet → cibeunying.jpg, buah-batu.jpg, margahayu.jpg, pajajaran.jpg
```
Foto otomatis dipakai kalau filenya ada; kalau belum ada, kartu tetap tampil tanpa foto.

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
Di HP/tablet (dan layar pendek) label selalu tampil; di desktop label muncul saat kursor hover
atau fokus keyboard. Semua hotspot bisa diketuk/diklik untuk lompat ke section terkait.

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

Cara kerja link delivery:
- Di kartu Lokasi, tombol GrabFood / GoFood / ShopeeFood hanya muncul untuk outlet yang
  URL-nya sudah diisi. Link langsung membuka halaman outlet di aplikasi/web platform itu.
- Di section Menu ada blok "Pesan antar via" yang hanya muncul kalau minimal satu outlet
  punya URL platform tersebut. Tombolnya menggulir pengunjung ke kartu Lokasi (`#outlet`),
  tempat link asli per outlet berada — bukan langsung checkout.
- Selama ketiga kolom URL masih kosong, blok di Menu dan tombol di kartu Lokasi tidak tampil.
- Jam buka outlet diambil dari kolom `opening_hours`; status "Buka sekarang / Tutup" dihitung
  otomatis dengan zona waktu Bandung (Asia/Jakarta).
- Tombol **Cari outlet terdekat** di section Lokasi meminta izin lokasi browser *saat diklik*
  (tidak otomatis saat halaman dibuka), lalu menyorot & memindahkan outlet **buka terdekat**
  ke urutan pertama beserta perkiraan jaraknya. Perhitungan jarak memakai kolom
  `latitude`/`longitude` (bisa diisi/ubah lewat admin → Outlet → Ubah).
- Karena browser seperti **Brave** memblokir lokasi secara default, tersedia juga dropdown
  **"Atau pilih area kamu…"** (Dago, Braga, Buah Batu, dll.) yang langsung menghitung outlet
  buka terdekat **tanpa izin lokasi**. Kalau izin lokasi ditolak, pengunjung tetap bisa memakai
  dropdown ini atau memilih outlet bertanda "Buka sekarang".
- Untuk mengaktifkan izin lokasi di Brave: klik ikon gembok/Shields di sebelah alamat website →
  **Location → Allow** (atau buka `brave://settings/content/location`). Pastikan website dibuka
  lewat `localhost` atau **HTTPS**; alamat `http://...` selain localhost ditolak Brave.

### Link Tokopedia per produk merch (checkout website sedang dimatikan)
Untuk publish pertama, **checkout di website dimatikan** (`SSST_CHECKOUT_ENABLED=false`).
Tombol pada tiap kartu merch langsung mengarah ke link Tokopedia di kolom
`tokopedia_url` (tabel `products`), bisa diisi/ubah lewat panel admin → Merch → Ubah.
Kalau kolom itu kosong, tombol beli **tidak ditampilkan** (tidak ada fallback ke
halaman Tokopedia umum).

Nanti kalau fitur checkout/payment gateway sudah siap dan ingin dipakai lagi:
set `SSST_CHECKOUT_ENABLED=true` di `.env`, lalu jalankan `php artisan config:clear`.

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

- Tema gelap: latar `#111110`, permukaan `#1d1b18`, teks `#f4f1ea`, teks sekunder `#c9c3b8`, aksen `#e8b27c`
- Tema terang (Menu, Galeri, Cerita): latar `#f2efe8`, permukaan `#fbf9f4`, teks `#1d1a15`, aksen `#8a4e1b`
- Status buka: hijau `#6fbf8b` (gelap) / `#2f7d4f` (terang)
- Judul = Creato Display (ExtraBold/Bold) · Isi = Creato Display (Regular/Medium) · Aksen tulisan tangan = Kopi Susu · Logo/kata kunci = Baligo

---

## 5. COMANDS HARIAN (Laragon Terminal)

```bash
cd C:\laragon\www\ssstcoffee
php artisan serve            # jalankan di http://127.0.0.1:8000
php artisan migrate          # update struktur database
php artisan db:seed --class=SSSTDatabaseSeeder   # isi ulang data awal
```
