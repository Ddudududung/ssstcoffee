# Design Style Guide — SSST Coffee

## 1. Arah Visual

SSST Coffee menggunakan visual yang:

- Gelap, monokrom, bersih, dan editorial.
- Ringkas, modern, dan mudah dipindai.
- Nyambung dengan aktivitas harian: setelah makan, berolahraga, atau perjalanan.
- Memadukan tipografi tegas dengan sentuhan doodle/tulisan tangan.
- Terlihat konsisten sebagai brand coffee companion, bukan toko ritel yang ramai.

Karakter utama:

- `#1d1d1f` sebagai dasar gelap utama.
- Membatasi palet utama pada **enam warna netral** agar komposisi tetap konsisten dan tidak terlalu ramai.
- Kontras tinggi antara putih terang (`#f5f5f7`) dan hitam gelap (`#1d1d1f`).
- Garis tipis untuk pemisah section dan kartu.
- Sudut membulat yang lembut, tetapi tidak berlebihan.
- Banyak ruang kosong sehingga konten tetap tenang.

## 2. Palet Warna Utama

> Warna dapat menentukan kuat atau lemahnya asosiasi pada suatu kategori. Warna juga memiliki dampak langsung pada UX serta keputusan pembelian. Karena penggunaan terlalu banyak warna dapat merusak komposisi, palet dibatasi pada **enam warna netral utama**.

| Nama / Token | HEX | CMYK | HSB | RGB | Penggunaan |
|---|---|---|---|---|---|
| **Neutral 1 (Black / Ink)** | `#1d1d1f` | `73 67 63 75` | `240 6 12` | `29 29 31` | Latar utama tema gelap, teks utama tema terang, dan elemen kontras tinggi |
| **Neutral 2 (Dark Surface)** | `#48484A` | `3 3 0 71` | `240 3 29` | `72 72 74` | Surface/kartu pada tema gelap, border kuat di tema gelap |
| **Neutral 3 (Dark Mid)** | `#737375` | `2 2 0 54` | `240 1 45` | `115 115 117` | Label dan metadata sekunder |
| **Neutral 4 (Light Mid)** | `#9F9FA1` | `6 1 0 37` | `240 1 63` | `159 159 161` | Teks sekunder/metadata pada tema gelap, latar kontras terang |
| **Neutral 5 (Light Border / Surface)** | `#CACACC` | `1 1 0 20` | `240 0 80` | `202 202 204` | Pemisah tipis, border, elemen sekunder tema terang |
| **Neutral 6 (Paper / Light BG)** | `#f5f5f7` | `1 1 0 3` | `240 0 96` | `245 245 247` | Latar utama tema terang, teks utama tema gelap, tombol primer |

### Warna Fungsional & Status

| Nama | Hex | Penggunaan |
|---|---|---|
| Ok | `#6FBF8B` / `#2F7D4F` | Status outlet buka (gelap / terang) |
| GrabFood | `#00B14F` | Tombol / dot delivery GrabFood |
| GoFood | `#E62129` | Tombol / dot delivery GoFood |
| ShopeeFood | `#F05123` | Tombol / dot delivery ShopeeFood |
| Tokopedia | `#03AC0E` | Tombol / dot kanal resmi Tokopedia |

### Aturan Penggunaan & Kontras Warna

- **Putih diatas gelap** (`#f5f5f7` di atas `#1d1d1f`, `#48484A`, `#737375`): digunakan untuk headline, teks utama, dan elemen penting pada tema gelap.
- **Hitam diatas terang** (`#1d1d1f` di atas `#9F9FA1`, `#CACACC`, `#f5f5f7`): digunakan untuk headline, teks utama, dan elemen penting pada tema terang.
- Tema diatur per section lewat class `.theme-dark` / `.theme-light`; semua warna diambil dari token di `public/css/landing.css`.
- Gunakan `#9F9FA1` / `#737375` untuk label dan metadata agar hierarki tetap jelas tanpa menurunkan keterbacaan.
- Hijau hanya digunakan untuk status outlet dan dot kanal resmi (Tokopedia, WhatsApp).
- Link harus terlihat jelas lewat underline, ikon `↗`, atau perubahan kontras/opacity saat hover.
- Hindari gradient dekoratif, glow, dan bayangan tebal; gradient hanya untuk overlay gelap di atas foto (slide galeri & kartu outlet).

## 3. Tipografi

### 3.1 Font Utama

| Peran | Font | Weight | Penggunaan |
|---|---|---|---|
| Logo dan kata kunci | Baligo / `SSSTeam Baligo` | 400–800 | Logo, tagline, aksen kata SSST |
| Heading | Creato Display | 700–800 | Headline dan judul section |
| Body | Creato Display | 400–600 | Paragraph, menu, outlet, dan UI |
| Aksen doodle | Kopi Susu / `SSST Kopi Susu` | Normal/700 | Tulisan tangan, label foto, aksen ilustrasi |

Font yang digunakan sepenuhnya berasal dari `public/fonts`:

```text
public/fonts/
├── Baligo-Light.otf
├── Baligo-Regular.otf
├── Baligo-Bold.otf
├── CreatoDisplay-Regular.otf
├── CreatoDisplay-Medium.otf
├── CreatoDisplay-Bold.otf
├── CreatoDisplay-ExtraBold.otf
└── KopiSusu.otf
```

Tidak menggunakan font Google sebagai font utama. Jika font custom gagal dimuat, gunakan font sistem lokal sebagai fallback yang netral:

- `system-ui`
- `-apple-system`
- `sans-serif`

### 3.2 Role Tipografi

| Elemen | Style |
|---|---|
| Hero | Creato Display ExtraBold, responsif `clamp(44px, 12.5vw, 92px)` → desktop `clamp(56px, 7vw, 94px)` |
| H1 section `.h1` | Creato Display ExtraBold, responsif `clamp(36px, 6vw, 64px)`, line-height 1.02 |
| H2/H3 | Creato Display Bold, 1.25rem–1.75rem |
| Body | Creato Display Regular, 0.9rem–1.05rem, line-height 1.6–1.75 |
| Label `.eyebrow` | Creato Display Medium, 0.75rem, sentence case, letter-spacing 0.02em, warna mid |
| Aksen tulisan tangan | Kopi Susu / `SSST Kopi Susu` |

### 3.3 Aturan Tipografi

- Heading menggunakan line-height sempit (0.95–1.05) dan letter-spacing negatif.
- Hero tidak boleh terlalu padat; pertahankan line-height mendekati `0.95`.
- Body copy menggunakan line-height sekitar `1.6–1.7`.
- Label memakai sentence case, tanpa uppercase dan tanpa letter-spacing lebar.
- Hindari penggunaan Baligo untuk seluruh isi halaman.
- Gunakan Baligo hanya untuk logo dan kata kunci brand.
-Muat semua font melalui `@font-face` dari path `/fonts/...` dengan `font-display: swap`.
-Gunakan weight yang sesuai: Baligo 300/400/700–800, Creato 400/500/700/800, dan Kopi Susu normal.
- Jangan menampilkan teks dengan kontras rendah pada latar gelap.

## 4. Spacing dan Layout

### 4.1 Container

- Lebar maksimum konten: `1320px`.
- Padding horizontal (`--gutter`): `1rem` (HP), `1.5rem` (≥640px), `2rem` (≥1024px).
- Section padding vertikal (`--section-pad`): `4rem` (HP), `5rem` (≥640px), `6.5rem` (≥1024px).
- Scroll offset navigasi: tinggi nav nyata (`64px` mobile / `68px` desktop), dihitung otomatis oleh JS.

### 4.2 Sistem Spacing

Gunakan skala yang konsisten:

- `0.25rem`: detail sangat kecil.
- `0.5rem`: jarak antar ikon, badge, atau elemen kecil.
- `0.75rem`: elemen terkait.
- `1rem`: jarak standar komponen.
- `1.25rem–1.5rem`: padding kartu dan blok konten.
- `2rem–4rem`: pemisah antar grup.
- `6rem`: padding antar section utama.

### 4.3 Grid

- Grid dua kolom digunakan pada section Cerita (≥900px).
- Grid outlet memakai satu kolom di HP dan dua kolom di ≥720px.
- Footer menggunakan grid brand, navigasi, dan informasi (≥900px).
- Merch memakai scroller horizontal + dot di bawah 700px; grid 2 kolom (≥700px), 3 kolom (≥900px), 5 kolom (≥1200px).
- Galeri memakai carousel: 1 slide per layar di HP, 2 di ≥700px, 3 di ≥1100px.

## 5. Komponen UI

### 5.1 Navigasi

- Navigasi `fixed` di bagian atas.
- Tinggi desktop: `68px`; mobile: `64px`.
- Latar transparan saat di bagian atas halaman.
- Saat scroll, navigasi memiliki latar gelap semi-transparan, border bawah, dan garis progres baca tipis di bawahnya.
- Link navigasi memakai sentence case, `13px`, weight 500; link aktif diberi garis bawah aksen.
- Mobile menampilkan tombol menu (44px) yang membuka sheet navigasi penuh: link besar bertumpuk, fokus terkunci di dalam sheet, `Escape` menutup, dan halaman di belakang tidak bisa di-scroll.
- Jarak antar target sentuh minimal 44px.

### 5.2 Badge dan Partner Button

Gunakan bentuk pill dengan:

- Border `1px` tipis.
- Border radius `100px`.
- Padding sekitar `0.5rem–0.75rem`.
- Warna teks terang atau mid.
- Transisi warna dan opacity saat hover.

Untuk tombol delivery (hanya muncul jika URL outlet terisi):

- GrabFood: hijau `#00B14F`.
- GoFood: merah `#E62129`.
- ShopeeFood: orange `#F05123`.
- Tokopedia: hijau `#03AC0E`.

Dot partner memakai warna masing-masing platform. Tombol delivery di section Menu
menggulir ke kartu Lokasi (`#outlet`) tempat link asli per outlet berada; tidak ada
permintaan lokasi atau pemilihan outlet otomatis.

### 5.3 Card

#### Card Merch

- Latar `Card`.
- Border `Border`.
- Border radius `16px`.
- Gambar berada di area persegi.
- Gambar menggunakan `object-fit: contain`.
- Harga dan CTA dipisahkan oleh garis tipis.
- Hover menaikkan kartu sedikit dan mempertegas border.

#### Card Outlet

- Border radius `20px`.
- Tinggi minimum `400px` di HP dan `440px` sejak 720px (grid 2 kolom).
- Foto menutupi seluruh area dengan `object-fit: cover`; crop `center 55%`.
- Informasi diletakkan di atas overlay gradient gelap dan **selalu terlihat** di semua ukuran layar (bukan hover-only): eyebrow kota, status buka/tutup, nama outlet, alamat, jam buka, dan tombol Buka Maps.
- Status "Buka sekarang / Tutup" dihitung dari `opening_hours` dengan zona waktu Asia/Jakarta, ditandai dot hijau/merah plus teks.

#### Card Galeri (carousel)

- Border radius `16px`, rasio `4:5`.
- Satu slide adalah satu card `<a>`: foto, overlay gradient gelap di bagian bawah, label kategori, judul, dan tombol panah.
- Foto membuka Instagram (`@ssstcoffee`) di tab baru; kartu event terakhir membuka WhatsApp admin.
- Carousel punya kontrol sebelumnya/berikutnya, penghitung `01 / 07`, progress bar, dot, dukungan keyboard (panah, Home, End), dan swipe/drag (GSAP Draggable).
- Jumlah slide per layar mengikuti lebar layar (1/2/3) sehingga jumlah posisi = slide − perView.

### 5.4 Menu Item

- Daftar menu tidak memakai kartu besar; section Menu memakai tema terang.
- Setiap item berupa baris tombol dengan nama dan deskripsi.
- Nama item memakai teks utama (`Ink`), deskripsi memakai `Ink mid`.
- Item aktif memiliki latar `Light surface`, border tipis, dan dot aksen di kanan.
- Klik/tap item mengganti foto besar di panel kiri dan caption tulisan tangan; hover dengan mouse juga melakukan preview.
- Category tab memakai pill dengan state aktif jelas (latar `Ink`, teks terang) dan mendukung navigasi panah kiri/kanan, Home, End.
- Kategori tanpa item menampilkan pesan jujur "Belum ada item di kategori ini."

### 5.5 Doodle dan Ilustrasi

- Doodle menggunakan warna border, mid, dan putih hangat.
- Gambar doodle ditempatkan sebagai background dekoratif dengan opacity rendah.
- Ilustrasi hero menggunakan SVG hitam-putih.
- Ilustrasi tidak boleh mengurangi keterbacaan teks.
- Elemen interaktif pada SVG harus memiliki hover, focus, dan label yang jelas.

## 6. Border dan Radius

| Elemen | Radius |
|---|---|
| Navigasi/card besar, frame foto menu | `20px` |
| Tombol, badge, chip, tab | `999px` (pill) |
| Item menu, card kecil | `14px` |
| Slide galeri, kontrol | `16px` / `50%` |

Border utama:

- Tebal `1px`.
- Warna `rgba(244, 241, 234, 0.10)` di tema gelap, `rgba(29, 26, 21, 0.10)` di tema terang.
- Border kuat untuk state hover/aktif: opacity `0.24` dari warna teks.

## 7. Hover dan Interaksi

- Gunakan transisi CSS pendek, sekitar `0.2s–0.3s`.
- Animasi utama (intro, reveal saat scroll, carousel, tab menu, sheet navigasi, draw SVG, tilt hero) dijalankan dengan GSAP + CustomEase `ssst` (`cubic-bezier(0.22, 1, 0.36, 1)`); durasi 0.3–1.1s.
- Satu easing untuk semua gerakan; tidak ada easing acak per komponen.
- Card/thumbnail bereaksi halus saat hover (border menguat, foto zoom ringan `1.03–1.04`).
- Navigasi mengubah link aktif dengan garis bawah aksen; saat scroll nav menjadi solid dan menampilkan progress bar.
- Smooth scroll satu halaman untuk semua anchor internal (durasi 0.9s, offset tinggi nav); fokus keyboard ikut pindah ke section tujuan.
- Hero map: hotspot membesar saat hover/focus, label muncul di desktop, klik/ketuk melompat ke section.
- `prefers-reduced-motion`: semua konten langsung terlihat, animasi/gerakan dimatikan, tetapi kontrol (tab, carousel, sheet, link) tetap berfungsi instan.
- Semua elemen interaktif harus memiliki focus state yang terlihat (`:focus-visible`).

## 8. Responsivitas

### Desktop (≥900px lebar & ≥521px tinggi)

- Container maksimum `1320px`; gutter `24px` (≥1024px: `32px`).
- Merch ditampilkan sebagai grid: 3 kolom (900–1199px), 5 kolom (≥1200px); dot disembunyikan sejak ≥700px.
- Navigasi menampilkan semua link utama; tombol hamburger disembunyikan.
- Hero memakai ruang landscape 1440×600, judul kiri + deskripsi/CTA kanan, dan tilt pointer halus.
- Galeri menampilkan 2 slide per layar (900–1099px) atau 3 slide per layar (≥1100px), dengan 7 posisi untuk 9 slide.

### Tablet (700–899px)

- Galeri menampilkan 2 slide per layar.
- Grid outlet 2 kolom sejak 720px; merch grid 2 kolom sejak 700px.
- Navigasi tetap memakai sheet mobile di bawah 900px.
- Layar pendek dengan orientation landscape (tinggi ≤520px, lebar berapa pun) memakai layout hero landscape-phone: teks kiri, peta kanan.

### Mobile (<700px)

- Container memakai gutter `16px`.
- Tinggi navigasi `64px`; link utama ada di dalam sheet yang dibuka tombol menu.
- Hero selalu setinggi `100svh` dan muat di layar: judul, deskripsi, CTA, dan peta kafe portrait 390×420 (rasio tetap, tidak terpotong).
- Di layar pendek (tinggi ≤520px, orientation landscape) hero berubah jadi dua kolom: teks di kiri, peta di kanan; hint disembunyikan; judul diperkecil agar tetap muat.
- Di portrait pendek (tinggi ≤600px) jarak dan ukuran judul dirapatkan agar peta tetap punya ruang.
- Merch memakai slider horizontal; card sekitar `78%` lebar viewport dengan peek card berikutnya.
- Dot navigation muncul untuk merch di bawah 700px (disembunyikan saat track berubah jadi grid).
- Galeri memakai carousel 1 slide per layar dengan swipe sentuh, drag mouse, tombol panah, dot, dan progress bar.
- Grid outlet menjadi satu kolom; kartu menampilkan foto, status, alamat, jam, dan tombol Maps.

## 9. Fotografi dan Aset

### Gaya Foto

- Foto harus hangat, natural, dan editorial.
- Hindari foto terlalu cerah atau terlalu berwarna.
- Area manusia, kopi, ruang, dan aktivitas harian lebih diprioritaskan.
- Foto produk merch menggunakan latar netral dan crop konsisten.

### Rasio

- Gambar menu: `4:3` di mobile, `4:5` di desktop, `object-fit: cover`.
- Gambar merch: persegi `1:1`, `object-fit: cover` dengan latar netral terang.
- Gambar galeri: `4:5` portrait di semua ukuran (satu slide penuh di mobile, 2-up di tablet, 3-up di desktop).
- Gambar outlet: landscape (sumber ±1600×1068), menutupi kartu.
- Logo: transparan dan mudah dibaca di latar gelap.
- Aset foto dioptimalkan (resize + kompresi) agar halaman tetap ringan; file asli disimpan terpisah, bukan di `public/`.

### Format

Format yang didukung:

- JPG
- JPEG
- PNG
- WebP
- SVG untuk aset ilustrasi sederhana

## 10. States

### Empty State

- Kategori menu tanpa item: pesan “Belum ada item di kategori ini.” di panel item, dan foto panel menampilkan “Belum ada item di kategori ini.”
- Menu item tanpa foto: panel foto menampilkan placeholder ikon gambar + “Foto: {nama item}”.
- Merch tanpa foto: placeholder ikon gambar + “Foto menyusul”.
- Galeri: hanya slide yang file fotonya ada yang dirender; kartu event WhatsApp selalu ada sebagai slide terakhir.
- Outlet tanpa foto: kartu tetap tampil; tombol Maps hanya muncul jika `maps_url` terisi.

### Active State

- Category tab aktif: latar `Ink` + teks terang; tab lain outline.
- Menu item aktif: latar `Light surface`, border, dan dot aksen.
- Dot carousel aktif memanjang dan berwarna aksen; dot merch aktif berwarna terang.
- Hotspot aktif/hover: gambar membesar `1.07`, label tampil (desktop), klik memberi feedback tekan.
- Link nav aktif: teks utama + garis bawah aksen; `aria-current="location"`.
- Status outlet buka: dot hijau + teks “Buka sekarang”; tutup: dot merah + “Tutup”.

### Loading dan Error

- Gambar yang gagal dimuat tidak boleh merusak layout; panel foto menu kembali ke placeholder.
- Jangan menampilkan elemen rusak atau alt text mentah.
- Integrasi eksternal (Instagram, WhatsApp, Tokopedia, Maps) tidak boleh mengubah layout utama jika gagal.
- Tanpa JavaScript atau dengan reduced motion, seluruh konten dan kontrol tetap terlihat dan bisa dipakai (progressive enhancement).

## 11. Aksesibilitas Visual

- Gunakan kontras tinggi untuk headline dan body penting.
- Jangan mengandalkan warna saja untuk status atau kategori.
- Dot dan tab harus memiliki `aria-label`.
- Gambar harus memiliki teks `alt` yang deskriptif.
- Elemen interaktif harus memiliki ukuran tap minimum yang nyaman.
- State hover tidak boleh menjadi satu-satunya bentuk penanda aktif.
- Teks di atas gambar perlu dilindungi gradient atau overlay gelap.

## 12. Implementasi Referensi

Style utama didefinisikan atau dirujuk dari:

- `public/css/landing.css` — token, tema, layout mobile-first, komponen, reduced motion.
- `resources/css/app.css` — entry Tailwind + base html/body.
- `resources/views/landing.blade.php` — markup halaman, ikon SVG inline, room SVG hero.
- `resources/js/app.js` + `resources/js/landing.js` — entry Vite & wiring GSAP.
- `resources/js/landing/core.js` — registrasi plugin (ScrollTrigger, ScrollToPlugin, Draggable, DrawSVGPlugin, CustomEase), easing `ssst`, helper scroll.
- `resources/js/landing/{nav,hero,menu,gallery,sections}.js` — interaksi + animasi per bagian.
- `app/Http/Controllers/LandingController.php` — data menu, galeri (`$galleryPlan`), background, jam buka.

Aturan visual yang tersimpan di kode harus mengikuti dokumentasi ini. Perubahan warna, font, radius, atau spacing utama sebaiknya diterapkan secara konsisten dari satu sumber agar tidak membuat section terasa terpisah.
