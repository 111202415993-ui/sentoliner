# 🍽️ Sentoliner

Sentoliner merupakan aplikasi berbasis web yang dikembangkan menggunakan **CodeIgniter 4** untuk membantu pengguna memperoleh informasi mengenai berbagai tempat kuliner. Aplikasi ini menyediakan fitur pencarian, pengelolaan data kuliner, ulasan pengguna, serta dashboard administrasi sehingga informasi kuliner dapat dikelola dengan lebih mudah.

---

## 📖 Tentang Project

Project ini dibuat sebagai implementasi pembelajaran Framework CodeIgniter 4 pada mata kuliah **Pemrograman Web Lanjut**. Sistem menyediakan dua hak akses, yaitu **Admin** dan **User**, dengan fitur yang disesuaikan berdasarkan peran masing-masing.

---

## 🛠️ Teknologi

- PHP 8
- CodeIgniter 4
- MySQL
- Bootstrap
- HTML
- CSS
- JavaScript
- Composer
- XAMPP

---

## 📁 Struktur Folder

```
sentoliner
│
├── app
├── public
├── writable
├── screenshots
├── .env.example
├── composer.json
├── spark
└── README.md
```

---

## ✅ Persyaratan

Pastikan perangkat telah memiliki:

- PHP 8.1 atau lebih baru
- Composer
- MySQL / MariaDB
- XAMPP atau Laragon
- Web Browser

---

## 🚀 Instalasi

Clone repository

```bash
git clone https://github.com/USERNAME/sentoliner.git
```

Masuk ke folder project

```bash
cd sentoliner
```

Install dependency

```bash
composer install
```

---

## ⚙️ Konfigurasi Environment

Salin file berikut

```
.env.example
```

menjadi

```
.env
```

Kemudian sesuaikan konfigurasi database pada file `.env`.

Contoh:

```env
database.default.hostname = localhost
database.default.database = sentoliner
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

---

## 🗄️ Konfigurasi Database

Buat database baru dengan nama

```
sentoliner
```

Selanjutnya jalankan migration dan seeder.

```bash
php spark migrate
```

```bash
php spark db:seed DatabaseSeeder
```

---

## ▶️ Menjalankan Aplikasi

Jalankan server CodeIgniter

```bash
php spark serve
```

Buka browser

```
http://localhost:8080
```

---

## 👤 Akun Demo

| Hak Akses | Username | Password |
|-----------|----------|----------|
| Admin | admin | 123456 |
| User | mars | 123456 |

---

## ✨ Fitur Utama

### 🏠 Halaman Beranda

Menampilkan informasi awal aplikasi serta menu navigasi menuju seluruh fitur.

```
Tambahkan screenshot:
screenshots/homepage.png
```

---

### 🍜 Data Kuliner

Menampilkan daftar kuliner lengkap beserta informasi yang tersedia.

```
Tambahkan screenshot:
screenshots/kuliner.png
```

---

### 🔍 Pencarian Kuliner

Memudahkan pengguna menemukan data kuliner berdasarkan kata kunci.

```
Tambahkan screenshot:
screenshots/search.png
```

---

### 📍 Detail Kuliner

Menampilkan informasi lengkap mengenai kuliner yang dipilih.

```
Tambahkan screenshot:
screenshots/detail.png
```

---

### 🔐 Login

Halaman autentikasi pengguna sebelum mengakses sistem.

```
Tambahkan screenshot:
screenshots/login.png
```

---

### ⚙️ Dashboard Admin

Digunakan administrator untuk mengelola data aplikasi.

```
Tambahkan screenshot:
screenshots/admin.png
```

---

## 🔒 Informasi Keamanan

Repository ini hanya menyediakan file `.env.example` sebagai contoh konfigurasi. File `.env` asli tidak disertakan karena berisi konfigurasi lokal yang bersifat pribadi.

---

## 👨‍💻 Pengembang

Project ini dikembangkan sebagai tugas **Ujian Akhir Semester Mata Kuliah Pemrograman Web Lanjut**.

---

## 📄 Lisensi

Repository ini digunakan untuk keperluan akademik dan pembelajaran.