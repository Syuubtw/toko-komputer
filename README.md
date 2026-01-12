# Laporan Proyek: Toko Komputer - Aplikasi E-Commerce Sederhana

## Identitas Proyek
- **Nama Proyek**: Toko Komputer
- **Framework**: Laravel 11.x
- **Tanggal**: January 12, 2026
- **Pengembang**: [Nama Anda]

## Deskripsi Proyek
Aplikasi web e-commerce sederhana untuk toko komputer yang memungkinkan pengguna melihat produk, menambah ke keranjang, checkout, dan pembayaran. Menggunakan konsep MVC dengan fitur CRUD lengkap untuk produk dan kategori.

## Ketentuan yang Dipenuhi

### A. Batasan Proyek
#### 1. Ketentuan Umum
- ✅ Menggunakan Laravel
- ✅ Menggunakan konsep MVC (Models, Views, Controllers)
- ✅ Menggunakan database MySQL (via Eloquent ORM)
- ✅ Menggunakan Eloquent ORM

#### 2. Database
- ✅ Minimal 3 tabel: users, categories, products
- ✅ Setiap tabel memiliki primary key (id)
- ✅ Setiap tabel minimal 3 kolom data

#### 3. Relasi Antar Tabel
- ✅ Minimal 1 relasi One-to-Many: Category hasMany Products

#### 4. Operasi CRUD
- ✅ Minimal 2 entitas CRUD lengkap: Products (index, create, store, show, edit, update, destroy)
- ✅ CRUD dilakukan melalui Controller

#### 5. Controller & Routing
- ✅ Minimal 2 Controller: ProductController, CartController, CheckoutController
- ✅ Menggunakan resource controller: Route::resource('products')
- ✅ Tidak ada logika bisnis di web.php

#### 6. Validasi
- ✅ Validasi pada tambah dan ubah data
- ✅ Menggunakan Form Request: StoreProductRequest, UpdateProductRequest

#### 7. Tampilan (View & CSS)
- ✅ Menggunakan Blade
- ✅ Halaman daftar data (products/index), form input (create, edit)
- ✅ Menggunakan CSS (Bootstrap + custom CSS)
- ✅ Tampilan rapi dan mudah digunakan

### B. Ketentuan Tambahan
- ✅ Autentikasi tidak wajib (tidak digunakan)
- ✅ Seeder ada (CategorySeeder, ProductSeeder)

## Fitur Utama
1. **Manajemen Produk**: CRUD lengkap dengan upload gambar
2. **Kategori Produk**: CRUD untuk kategori
3. **Keranjang Belanja**: Session-based cart dengan update quantity
4. **Checkout**: Form data diri, alamat, metode pembayaran (Transfer BRI/BNI, COD)
5. **Pembayaran**: Simulasi pembayaran dengan pengurangan stok otomatis
6. **UI/UX**: Responsive dengan animasi hover dan badge notifikasi

## Teknologi yang Digunakan
- **Backend**: Laravel 11.x, PHP 8.x
- **Database**: MySQL
- **Frontend**: Blade, Bootstrap 5, Custom CSS
- **Version Control**: Git

## Struktur Database
- **users**: id, name, email, password, dll.
- **categories**: id, name
- **products**: id, name, price, stock, description, image, category_id

## Cara Instalasi
1. Clone repository: `git clone [URL_REPO]`
2. Install dependencies: `composer install`
3. Copy .env: `cp .env.example .env`
4. Generate key: `php artisan key:generate`
5. Setup database di .env
6. Migrate: `php artisan migrate`
7. Seed: `php artisan db:seed`
8. Jalankan: `php artisan serve`

## File Output
- **Source Code**: toko-komputer.zip (upload ke Google Drive)
- **Database**: database_backup.sql (upload ke Google Drive)
- **Link Repository**: [Masukkan link GitHub di sini]

## Kesimpulan
Proyek ini memenuhi semua ketentuan yang diberikan dengan fitur e-commerce dasar yang lengkap. Kode bersih, terstruktur, dan siap untuk pengembangan lebih lanjut.

---
*Dibuat untuk memenuhi tugas proyek Laravel.*

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
