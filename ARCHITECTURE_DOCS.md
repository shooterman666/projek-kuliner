# Dokumentasi Arsitektur & Teknis Aplikasi "RasaLokal"

Dokumen ini membedah arsitektur internal, struktur database, serta alur proses pengembangan aplikasi RasaLokal. Panduan teknis komprehensif ini bertujuan memudahkan pemahaman fungsionalitas bagi para pengembang maupun sebagai bahan referensi pendukung sidang/UTS.

---

## 1. System Flow (Cara Kerja MVC)

RasaLokal dikembangkan dengan *framework* **CodeIgniter 4** yang mengadopsi pola arsitektur **Model-View-Controller (MVC)**. Pola ini memisahkan lapisan data, manipulasi logika, dan antarmuka pengguna demi kode yang lebih *maintainable*.

**Contoh Alur Request (Halaman Detail Kuliner):**
1. **User Request**: User mengakses URL `/tempat/1` melalui browser.
2. **Routing (`app/Config/Routes.php`)**: Router CI4 mendeteksi pola URL dan mengarahkannya ke `Home::detail($id)` dengan membawa parameter `$id = 1`.
3. **Controller (`app/Controllers/Home.php`)**:
   - Menjalankan logika bisnis dengan memanggil instansiasi `PlaceModel` dan `ReviewModel`.
   - Mengambil (Query) satu data spesifik (beserta data `JOIN` dari kategori tabel).
   - Mengambil semua deretan data ulasan (Review) milik tempat tersebut melalui query `where('place_id', $id)`.
   - Menggabungkan (*packing*) hasil data tersebut menjadi array asosiatif `$data`.
4. **View**: Controller merespons dengan memanggil metode `return view('home/detail', $data);` untuk melempar parameter data ke presentasi Visual (*view layer*) HTML.
5. **Rendering**: Sistem View Engine mengolah data dan menginjeksikannya ke dalam kerangka *Master Layout*, sebelum akhirnya dikembalikan ke browser pengguna sebagai bentuk HTML utuh.

---

## 2. Database Architecture (ERD & 3NF)

Desain struktur data dirancang secara sistematis dengan menerapkan prinsip **Third Normal Form (3NF)** guna menghindari perulangan data (anomali) dan memastikan setiap kolom tidak bertumpu langsung (*transitive dependency*) pada *Primary Key*.

> **Referensi Visual:** Lihat berkas visualisasi `rasalokal_erd.mmd` yang terletak di *root* proyek.

Struktur dipecah menjadi tiga jenis tabel:
- **Tabel Master**:
  - `USERS`: Menyimpan identitas otentikasi akun dan izin otorisasi (*Role*).
  - `CATEGORIES` & `TAGS`: Metadata konstan untuk mengelompokkan jenis lokasi kuliner.
- **Tabel Transaksi**:
  - `PLACES`: Pusat data tempat kuliner. Dihubungkan secara referensial (Foreign Key) dengan pembuat ulasan (`user_id`) dan jenisnya (`category_id`).
  - `REVIEWS`: Entitas relasional *One-to-Many* (Satu *Place* dan Satu *User* dapat memiliki *Many* ulasan unik).
- **Tabel Pivot (Junction)**:
  - `PLACE_TAGS`: Tabel perantara untuk mendirikan relasi kompleks *Many-to-Many* antara entitas `PLACES` dengan `TAGS`. 

---

## 3. Security & Middleware (Filters)

Untuk mengamankan rute aplikasi secara sentral, aplikasi memanfaatkan **CI4 Filters** (setara dengan konsep *Middleware*). Mekanisme ini menjamin keamanan RBAC (*Role-Based Access Control*).

- Saat *login* berhasil divalidasi, sistem mendaftarkan sesi pengguna (`session()->set('role', 'admin')`).
- **`AdminFilter`**: Dipasang pada grup *route* `/admin/*`. Saat ada permintaan, metode `before()` mendeteksi variabel `role` dari *session*. Jika role bukan `admin`, request otomatis ditolak dan diarahkan ke *login* mencegah pencurian rute paksa (*forced browsing*).
- **`KontributorFilter`**: Menerapkan mekanisme serupa untuk mencegah peretasan dan penyalahgunaan wewenang di ruang lingkup modul submission, serta mengamankan hak modifikasi (*edit/delete*).

---

## 4. Frontend & API Integration

Pengalaman antarmuka interaktif pada RasaLokal sangat bergantung pada pemanfaatan integrasi API Eksternal serta pengolahan JavaScript Modern:

- **Geocoding Otomatis (Nominatim OpenStreetMap)**: 
  Saat pengguna mengetikkan kata kunci alamat di halaman "Tambah Tempat", fungsi *Event Listener* akan di-trigger untuk menembakkan (*fetch*) protokol **AJAX** ke API eksternal `nominatim.openstreetmap.org`. JSON yang direspon dikonversi dan hasil teratas koordinat latitudinal (*latitude*) serta longitudinal (*longitude*)-nya dimanipulasi dengan JavaScript untuk mengisi otomatis *(auto-populate)* dua *input hidden field* guna dikirimkan secara sekuensial melalui metode POST.
- **Render Peta Interaktif (Leaflet.js)**:
  Saat membuka suatu halaman detail, nilai desimal lat/lng yang ditarik dari *database* langsung di-*pass* menjadi variabel ke dalam tag `<script>`. Variabel tersebut dimuat ke pustaka **Leaflet.js** untuk merender kanvas peta (*tile layer*) lengkap dengan *marker* koordinat secara akurat tanpa *resource browser* yang memberatkan.

---

## 5. Template Engine (Section & Layouting)

Arsitektur kerangka dasar antarmuka (UI) dikelola dengan integrasi **View Layouting CI4**.

- **Master Layout (`layout/main.php`)**: Mengandung struktur tulang punggung HTML fundamental (`<html>`, `<head>`, navigasi, CDN Bootstrap/SweetAlert2, dan `<footer>`). Master ini mendelegasikan ruang modifikasi ke blok render bawaan CI4: `<?= $this->renderSection('content') ?>`.
- **Ekstensi Dinamis**: Setiap halaman anak (*child views* seperti `home/index`, `admin/dashboard`) tidak lagi menduplikasi kode panjang. Mereka memanggil instruksi `<?= $this->extend('layout/main') ?>` di baris teratas, dan memuat konten yang sangat terisolir dan rapi di dalam `<?= $this->section('content') ?>`. Pendekatan ini membuat siklus pemeliharaan (*maintenance*) antarmuka menjadi sangat bersih (*clean*) dan minimal.
