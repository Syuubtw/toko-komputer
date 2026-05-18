# Laporan Proyek: Toko Komputer - Aplikasi E-Commerce Sederhana

## 1. Halaman Sampul

**LAPORAN PROYEK AKHIR**  
**MATA KULIAH: PEMROGRAMAN WEB LANJUT**  
**JUDUL PROYEK: TOKO KOMPUTER - APLIKASI E-COMMERCE SEDERHANA**  

**Disusun Oleh:**  
[Nama Lengkap Anda]  
[NIM Anda]  
[Kelas/Program Studi]  

**Dosen Pengampu:**  
[Nama Dosen]  

**Tanggal Pengumpulan:**  
12 Januari 2026  

**Universitas/Institusi:**  
[Universitas Teknologi Digital Indonesia]  

---

## 2. Pendahuluan

### Latar Belakang
Dalam era digital saat ini, perdagangan elektronik atau e-commerce telah menjadi bagian penting dari kehidupan sehari-hari. Banyak bisnis, termasuk toko komputer, beralih ke platform online untuk menjangkau pelanggan lebih luas. Namun, banyak UMKM masih kesulitan mengembangkan sistem e-commerce yang sederhana dan efektif. Proyek ini bertujuan untuk membangun aplikasi web e-commerce sederhana menggunakan framework Laravel yang dapat membantu toko komputer dalam mengelola produk dan memproses transaksi online.

Proyek ini dikembangkan sebagai bagian dari tugas akhir mata kuliah Pemrograman Web Lanjut, dengan fokus pada implementasi konsep MVC (Model-View-Controller), operasi CRUD, dan validasi data menggunakan Laravel Framework.

### Tujuan Aplikasi
Tujuan utama dari pengembangan aplikasi Toko Komputer adalah sebagai berikut:
1. Membuat platform e-commerce sederhana yang memungkinkan pengguna melihat dan membeli produk komputer.
2. Mengimplementasikan fitur manajemen produk dan kategori secara lengkap.
3. Menyediakan sistem keranjang belanja dan checkout yang user-friendly.
4. Menerapkan konsep pemrograman berorientasi objek dengan framework Laravel.
5. Memenuhi semua ketentuan teknis yang telah ditentukan dalam spesifikasi proyek.

---

## 3. Deskripsi Sistem

### Gambaran Singkat Aplikasi
Aplikasi Toko Komputer adalah sistem web-based yang dibangun menggunakan framework Laravel 11.x dengan database MySQL. Aplikasi ini mengadopsi arsitektur MVC (Model-View-Controller) untuk memisahkan logika bisnis, tampilan, dan kontrol aplikasi. Sistem ini terdiri dari beberapa modul utama yaitu manajemen produk, kategori, keranjang belanja, dan proses checkout.

Antarmuka pengguna dikembangkan menggunakan template Blade dengan framework CSS Bootstrap 5, yang memastikan tampilan responsif dan mudah digunakan di berbagai perangkat. Database menggunakan Eloquent ORM untuk interaksi data yang efisien dan aman.

### Fitur Utama
Aplikasi ini memiliki fitur-fitur utama sebagai berikut:
1. **Manajemen Produk**: Tambah, lihat, edit, dan hapus produk dengan upload gambar.
2. **Manajemen Kategori**: Kelola kategori produk dengan operasi CRUD lengkap.
3. **Keranjang Belanja**: Sistem keranjang berbasis session dengan update quantity real-time.
4. **Checkout & Pembayaran**: Form data pengiriman dan simulasi pembayaran (Transfer Bank BRI/BNI atau COD).
5. **Validasi Data**: Validasi input menggunakan Form Request untuk keamanan data.
6. **UI/UX Interaktif**: Tampilan dengan animasi hover, badge notifikasi, dan navigasi yang intuitif.

---

## 4. Perancangan

### Struktur Tabel & Relasi
Database aplikasi terdiri dari 3 tabel utama dengan relasi One-to-Many antara kategori dan produk.

Struktur tabel adalah sebagai berikut:

#### Tabel `users`
- `id` (Primary Key, Auto Increment) - ID unik pengguna
- `name` (Varchar, Nama pengguna) - Nama lengkap pengguna
- `email` (Varchar, Unique, Email pengguna) - Alamat email yang unik
- `password` (Varchar, Password terenkripsi) - Kata sandi yang di-hash
- `created_at` & `updated_at` (Timestamp) - Waktu pembuatan dan pembaruan data

#### Tabel `categories`
- `id` (Primary Key, Auto Increment) - ID unik kategori
- `name` (Varchar, Nama kategori) - Nama kategori produk
- `created_at` & `updated_at` (Timestamp) - Waktu pembuatan dan pembaruan data

#### Tabel `products`
- `id` (Primary Key, Auto Increment) - ID unik produk
- `name` (Varchar, Nama produk) - Nama produk komputer
- `price` (Decimal, Harga produk) - Harga produk dalam rupiah
- `stock` (Integer, Jumlah stok) - Jumlah stok tersedia
- `description` (Text, Deskripsi produk) - Deskripsi detail produk
- `image` (Varchar, Path gambar produk) - Path file gambar produk
- `category_id` (Foreign Key ke categories.id) - ID kategori produk
- `created_at` & `updated_at` (Timestamp) - Waktu pembuatan dan pembaruan data

**Relasi Antar Tabel:**
Relasi yang digunakan adalah One-to-Many, di mana satu kategori dapat memiliki banyak produk. Relasi ini diimplementasikan menggunakan Eloquent ORM dengan foreign key `category_id` di tabel products yang mereferensikan kolom `id` di tabel categories.

### Controller yang Digunakan
Aplikasi menggunakan 4 controller utama dengan implementasi resource controller sebagai berikut:

1. **ProductController**: Mengelola operasi CRUD untuk produk dengan method index, create, store, show, edit, update, destroy. Controller ini menggunakan Form Request StoreProductRequest dan UpdateProductRequest untuk validasi.

2. **CategoryController**: Mengelola operasi CRUD untuk kategori dengan method yang sama seperti ProductController.

3. **CartController**: Mengelola keranjang belanja dengan method index, add, update, remove. Controller ini menggunakan session untuk penyimpanan data keranjang.

4. **CheckoutController**: Mengelola proses checkout dan pembayaran dengan method index, store, payment, complete. Controller ini juga bertanggung jawab mengurangi stok produk setelah checkout berhasil.

Routing menggunakan resource controller untuk Product dan Category, yang memastikan pola RESTful API yang konsisten.

---

## 5. Implementasi

### Penjelasan Singkat CRUD
Operasi CRUD diimplementasikan pada dua entitas utama yaitu Produk dan Kategori dengan penjelasan sebagai berikut:

**Create (Tambah Data):**
Proses penambahan data dilakukan melalui form input yang telah divalidasi menggunakan StoreProductRequest atau UpdateProductRequest. Untuk produk, pengguna dapat mengupload gambar yang disimpan di direktori storage/app/public/products. Data hanya akan disimpan ke database setelah melewati proses validasi yang ketat.

**Read (Baca Data):**
Data ditampilkan melalui halaman index yang menampilkan daftar produk atau kategori. Halaman detail produk (show) menampilkan informasi lengkap satu produk. Data diambil menggunakan Eloquent ORM dengan optimasi query untuk performa yang baik.

**Update (Ubah Data):**
Proses pembaruan data dilakukan melalui form edit yang sudah terisi data sebelumnya. Validasi menggunakan UpdateProductRequest memastikan data yang diubah valid. Jika ada gambar baru diupload, gambar lama akan dihapus dari storage.

**Delete (Hapus Data):**
Penghapusan data dilakukan dengan konfirmasi melalui method DELETE. Gambar produk akan dihapus dari storage secara otomatis. Sistem mencegah penghapusan kategori yang masih memiliki produk terkait melalui foreign key constraint.

### Contoh Tampilan Aplikasi
Berikut adalah contoh tampilan aplikasi yang telah dikembangkan:

1. **Halaman Utama**: Menampilkan grid produk dalam bentuk kartu dengan gambar, nama, harga, dan tombol "Masukkan Keranjang" yang memiliki efek animasi hover.

2. **Halaman Keranjang**: Menampilkan daftar produk dalam keranjang dengan kemampuan update quantity secara real-time dan perhitungan total pembayaran otomatis.

3. **Halaman Checkout**: Berisi form input data diri (nama, email, telepon, alamat) beserta ringkasan pesanan untuk memudahkan pengguna memverifikasi pesanan.

4. **Halaman Pembayaran**: Menyediakan pilihan metode pembayaran antara Transfer Bank BRI, Transfer Bank BNI, atau Cash on Delivery (COD) dengan informasi rekening yang jelas.

5. **Halaman Sukses**: Menampilkan konfirmasi bahwa checkout telah berhasil dengan pengurangan stok produk secara otomatis.

Semua tampilan menggunakan Bootstrap 5 dengan tambahan custom CSS untuk menciptakan efek interaktif seperti animasi tombol, efek hover, dan badge notifikasi keranjang.

---

## 6. Pengujian

### Uji Tambah, Ubah, Hapus Data
Pengujian dilakukan secara manual melalui antarmuka web dengan skenario pengujian sebagai berikut:

**Uji Tambah Data (Create):**
Pengguna mengakses halaman tambah produk di route /products/create. Form diisi dengan data: Nama="Mouse Gaming", Harga=150000, Stok=20, Kategori="Aksesoris". Gambar produk diupload melalui input file. Setelah klik tombol "Simpan", data berhasil tersimpan dan pengguna di-redirect ke halaman index dengan pesan sukses. Verifikasi dilakukan dengan memastikan data muncul di daftar produk beserta gambar yang terupload.

**Uji Ubah Data (Update):**
Pengguna mengklik tombol "Edit" pada produk tertentu. Form edit sudah terisi data sebelumnya. Harga diubah menjadi 175000 dan stok menjadi 15. Setelah klik "Update", data berhasil diperbarui dan pengguna di-redirect ke halaman index. Verifikasi dilakukan dengan memeriksa perubahan harga dan stok di database serta tampilan aplikasi.

**Uji Hapus Data (Delete):**
Pengguna mengklik tombol "Hapus" pada produk yang ingin dihapus. Sistem meminta konfirmasi penghapusan. Setelah konfirmasi, data produk terhapus dari database. Verifikasi dilakukan dengan memastikan produk tidak muncul lagi di daftar dan gambar terhapus dari direktori storage.

**Uji Keranjang & Checkout:**
Pengguna menambahkan produk ke keranjang melalui tombol "Masukkan Keranjang". Badge jumlah produk muncul di navbar. Di halaman keranjang, quantity dapat diupdate secara real-time dan total harga berubah otomatis. Proses checkout dimulai dengan mengisi form data diri, memilih metode pembayaran, dan menyelesaikan transaksi. Setelah checkout berhasil, stok produk berkurang sesuai quantity yang dibeli.

Semua skenario pengujian berhasil dilalui tanpa error. Validasi form berfungsi dengan baik, data tersimpan dengan benar, dan tidak ada kebocoran keamanan.

---

## 7. Penutup

### Kesimpulan
Proyek Toko Komputer telah berhasil dikembangkan sesuai dengan semua ketentuan yang ditentukan dalam spesifikasi proyek. Aplikasi e-commerce sederhana ini berhasil mengimplementasikan konsep MVC Laravel dengan baik, operasi CRUD yang lengkap untuk produk dan kategori, validasi menggunakan Form Request, serta tampilan yang responsif dan user-friendly.

Fitur-fitur utama seperti keranjang belanja, proses checkout, dan simulasi pembayaran telah berfungsi dengan optimal. Database dengan 3 tabel utama dan relasi One-to-Many telah dirancang dan diimplementasikan secara efektif menggunakan Eloquent ORM Laravel.

### Saran
Untuk pengembangan selanjutnya, beberapa saran yang dapat dipertimbangkan adalah:
1. Menambahkan sistem autentikasi pengguna agar admin dapat mengelola produk dengan lebih aman dan terkendali.
2. Mengintegrasikan payment gateway yang sesungguhnya seperti Midtrans atau Gopay untuk transaksi pembayaran yang nyata.
3. Menambahkan fitur review dan rating produk dari pembeli untuk meningkatkan interaktivitas aplikasi.
4. Mengoptimalkan performa aplikasi dengan implementasi caching dan pagination yang lebih advanced.
5. Menambahkan unit testing secara menyeluruh untuk memastikan kualitas kode dan mencegah bug di masa depan.

Dengan demikian, proyek ini telah memenuhi tujuan pembelajaran mata kuliah Pemrograman Web Lanjut dan dapat dijadikan sebagai fondasi yang kuat untuk pengembangan aplikasi e-commerce yang lebih kompleks dan komprehensif.

---

## D. Pengumpulan
- Proyek dan aplikasi dikumpulkan paling lambat minggu terakhir kuliah
- Dikumpulkan lewat elearning

*Dibuat untuk memenuhi tugas proyek Laravel.*