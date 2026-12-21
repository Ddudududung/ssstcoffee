# PRD - SSST Coffee Brand Portal
## 1. Produk

Website satu halaman (Laravel) untuk mengenalkan SSST Coffee, dengan penjualan merch skala kecil dan dashboard admin.

- Motto: "Titik singgah, bukan destinasi"
- Tagar: #AlwaySSST

## 2. Tujuan

1. **Utama:** brand awareness bagi orang yang belum mengenal SSST.
2. **Pendukung:** penjualan merch lewat website.

## 3. Pengguna

1. **Pengunjung baru:** datang dari link Instagram (perkiraan ratusan orang).
2. **Pembeli merch:** memesan secara pre-order (PO).
3. **Mitra event:** misalnya penyelenggara event lari.
4. **Admin:** tim non-teknis.

## 4. Halaman Publik

Urutan section:

1. **Hero:** dalam beberapa detik menjelaskan apa itu SSST.
2. **Menu kopi:** foto, nama, dan deskripsi minuman jadi. Klik gambar membuka Tokopedia/Shopee di tab baru. Tidak bisa dibeli di website.
3. **Merch:** foto, nama, deskripsi, harga, periode PO, tombol pesan.
4. **Instagram:** grid post terbaru, klik menuju Instagram.
5. **Event:** ajakan kerja sama dan tombol WhatsApp dengan pesan siap isi.
6. **Lokasi:** kartu outlet (nama, alamat, jam buka). Klik membuka Google Maps.

Link menu atau outlet yang kosong tidak ditampilkan sebagai tombol aktif.

## 5. Pemesanan Merch

### 5.1 Alur

1. Pembeli memilih merch saat PO dibuka.
2. Pembeli mengisi nama, nomor WhatsApp, alamat, dan jumlah.
3. Pesanan masuk dashboard dan notifikasi dikirim ke WhatsApp SSST.
4. Admin memasukkan ongkir sesuai tarif resmi jasa paket (tanpa API kurir).
5. Sistem membuat QRIS dinamis (payment gateway) sebesar harga barang + ongkir.
6. Pembeli membayar, status berubah otomatis.
7. Admin memproses, mengirim, lalu menandai "Dikirim".

### 5.2 Status Pesanan

1. Menunggu ongkir
2. Menunggu pembayaran
3. Dibayar
4. Diproses
5. Dikirim
6. Kedaluwarsa (otomatis jika QRIS lewat batas waktu)

### 5.3 Aturan

1. Pesanan hanya bisa dibuat saat periode PO terbuka.
2. QRIS baru dibuat setelah ongkir diisi.
3. Status "Dibayar" hanya berasal dari webhook payment gateway yang terverifikasi.

## 6. Dashboard Admin

Wajib login. Semua bisa dikelola tanpa kode atau terminal.

1. **Menu kopi:** tambah, ubah, hapus, foto, link Tokopedia/Shopee, tampil/sembunyi.
2. **Merch:** tambah, ubah, hapus, foto, harga, periode PO.
3. **Outlet:** ubah alamat, jam buka, foto, link Maps.
4. **Pesanan:** lihat data pembeli, isi ongkir, ubah status.
5. **Analytics:**
   - jumlah pengunjung dan sumbernya (termasuk Instagram)
   - merch: dilihat, dipesan, dibayar
   - kopi: klik ke marketplace per menu

## 7. Kebutuhan Non-Fungsional

1. Mengutamakan tampilan HP.
2. Gambar dikompres agar halaman cepat terbuka.
3. Kunci payment gateway tersimpan di server.
4. Data pembeli hanya bisa diakses admin.
5. Gangguan Instagram atau payment gateway tidak membuat halaman error.
6. Visual gelap, hangat, editorial. Teks sedikit, foto dominan.

## 8. Di Luar Ruang Lingkup

1. Penjualan kopi di website.
2. Akun pelanggan, keranjang tersimpan, loyalty, promo.
3. Ongkir otomatis dan manajemen stok.
4. Booking meja dan formulir event.
5. Integrasi API Tokopedia/Shopee dan POS.
6. CMS penuh (edit bebas tata letak dan halaman).

## 9. Selesai Jika

1. Semua section tampil rapi di HP dan desktop.
2. Semua link keluar menuju tujuan yang benar.
3. Satu pesanan uji berjalan dari pesan sampai "Dikirim".
4. QRIS kedaluwarsa mengubah status secara otomatis.
5. Admin non-teknis bisa mengganti menu dan foto tanpa bantuan.
6. Klik dan kunjungan tercatat di dashboard.

## 10. Belum Diputuskan

1. Penyedia payment gateway dan batas waktu QRIS.
2. Cara pembeli menerima QRIS (halaman pesanan atau dikirim via WhatsApp).
3. Notifikasi WhatsApp otomatis (butuh layanan WhatsApp API) atau pembeli mengirim pesan siap isi.
4. Instagram otomatis (API) atau foto dipilih admin.