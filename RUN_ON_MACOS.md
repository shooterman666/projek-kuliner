# Panduan Menjalankan RasaLokal Secara Native di macOS

Panduan komprehensif ini dirancang untuk memudahkan Anda melakukan setup dan menjalankan proyek web RasaLokal di lingkungan macOS tanpa menggunakan mesin virtual atau Docker.

## Prerequisites

Pastikan perangkat lunak dasar berikut telah terinstal pada mesin macOS Anda:
- **Git**: Untuk melakukan kloning repository.
- **PHP**: Minimal versi 8.1 (sangat direkomendasikan menginstal via Homebrew: `brew install php`).
- **Composer**: Dependency Manager untuk PHP (`brew install composer`).
- **MySQL Server**: Anda bebas memilih layanan database server seperti **DBngin** (rekomendasi terbaik, sangat ringan), **MAMP**, atau menggunakan **Homebrew** (`brew install mysql`).

---

## Step 1: Clone Repository

Buka aplikasi Terminal, arahkan ke direktori pilihan Anda, lalu jalankan perintah berikut untuk mengunduh kode sumber proyek:

```bash
git clone [URL_REPO_GITHUB_ANDA] project-kuliner
cd project-kuliner
```
*(Catatan: Ganti `[URL_REPO_GITHUB_ANDA]` dengan tautan repository Git Anda.)*

---

## Step 2: Install Dependencies

Aplikasi ini menggunakan berbagai library dari ekosistem CodeIgniter 4. Untuk mengunduh library yang dibutuhkan, jalankan:

```bash
composer install
```

---

## Step 3: Setup Environment

Aplikasi membutuhkan file variabel lingkungan (`.env`) agar dapat berjalan. 

1. Gandakan file bawaan dengan perintah berikut:
   ```bash
   cp .env.example .env
   ```

2. Buka file `.env` menggunakan teks editor Anda (misal: VS Code) dan sesuaikan konfigurasi wajib berikut:

   **A. Base URL**
   Hilangkan tanda pagar (`#`) dan sesuaikan URL menjadi:
   ```ini
   app.baseURL = 'http://localhost:8080'
   ```

   **B. Konfigurasi Database**
   Karena sebelumnya aplikasi menggunakan jaringan internal Docker (hostname `db`), Anda **wajib** mengubah konfigurasi ini agar mengarah ke layanan database native macOS Anda.
   ```ini
   # Ubah dari 'db' menjadi 127.0.0.1 atau localhost
   database.default.hostname = 127.0.0.1
   database.default.database = kuliner_db
   database.default.username = root
   # Sesuaikan password dengan MySQL Anda. Jika menggunakan DBngin, biarkan kosong.
   database.default.password = 
   database.default.DBDriver = MySQLi
   ```

---

## Step 4: Database Preparation

Sebelum melakukan migrasi data, pastikan Anda telah membuat wadah *database* yang kosong.
1. Buka Database Client Anda (contoh: **TablePlus**, **Sequel Ace**, atau **phpMyAdmin**).
2. Buat *database* baru (Create New Database) dan beri nama tepat: `kuliner_db`.

Setelah database dibuat, eksekusi perintah migrasi dan seeder secara berurutan di terminal:
```bash
# Menjalankan migrasi untuk menstrukturkan tabel (sekaligus me-reset jika sudah ada isinya)
php spark migrate:refresh

# Memasukkan dummy data otentik (Akun Users, Data Kuliner, dan Ulasan)
php spark db:seed DatabaseSeeder
```

---

## Step 5: Run Application

Semuanya sudah siap! Jalankan server pengembangan bawaan dari CodeIgniter 4:

```bash
php spark serve
```

Akses aplikasi RasaLokal melalui browser di URL berikut:
👉 **[http://localhost:8080](http://localhost:8080)**

### Kredensial Akun Dummy
Jika Anda membutuhkan akses fitur manajemen, silakan *login* menggunakan informasi di bawah ini:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@kuliner.local` | `password` |
| **Kontributor** | `kontributor@kuliner.local` | `password` |
