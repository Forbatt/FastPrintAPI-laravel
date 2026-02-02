# Tes Teknis Junior Programmer - Kevin Thenadi

Repository ini berisi source code untuk Tes Teknis Junior Programmer di FastPrint Indonesia. Aplikasi ini dibangun menggunakan Framework **Laravel** dan **Bootstrap**.

## Fitur Utama

Aplikasi ini memiliki fitur CRUD lengkap dan integrasi API pihak ketiga:

1.  **Sinkronisasi API (Import Data)**
    - Menarik data produk dari API Recruitment FastPrint.
    - **Smart Auth:** Menggunakan algoritma dinamis untuk menangani autentikasi username/password yang berubah-ubah mengikuti waktu server (Time-based Authentication).
2.  **Manajemen Produk (CRUD)**
    - **Create:** Tambah produk baru dengan validasi input angka dan teks wajib.
    - **Read:** Menampilkan daftar produk dengan Pagination dan Badge status.
    - **Update:** Edit data produk yang sudah ada.
    - **Delete:** Hapus produk dengan pop-up konfirmasi yang aman (menyebutkan nama produk).
3.  **UI/UX**
    - Tampilan responsif menggunakan Bootstrap 5.
    - Notifikasi (Flash Message) sukses saat data berhasil disimpan atau dihapus.

## Teknologi yang Digunakan
- **Backend:** Laravel 12 / PHP 8.2+
- **Frontend:** Blade Template + Bootstrap 5
- **Database:** MySQL
- **HTTP Client:** cURL / Guzzle (untuk API Request)

## Cara Instalasi & Menjalankan Project

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di komputer lokal:

1.  **Clone Repository**
    ```bash
    git clone [https://github.com/USERNAME_GITHUB_ANDA/NAMA_REPO_ANDA.git](https://github.com/USERNAME_GITHUB_ANDA/NAMA_REPO_ANDA.git)
    cd NAMA_REPO_ANDA
    ```

2.  **Install Dependency**
    ```bash
    composer install
    ```

3.  **Konfigurasi Environment**
    - Duplikat file `.env.example` dan ubah namanya menjadi `.env`.
    - Sesuaikan konfigurasi database di file `.env`:
      ```env
      DB_DATABASE=nama_database_anda
      DB_USERNAME=root
      DB_PASSWORD=
      ```

4.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

5.  **Import Database**
    - Buat database baru di phpMyAdmin.
    - Import file SQL yang telah disediakan.
    - **Lokasi File:** File database terdapat di dalam folder:
      📂 `import database/fastprint_db.sql`

6.  **Jalankan Server**
    ```bash
    php artisan serve
    ```

7.  **Akses Aplikasi**
    Buka browser dan kunjungi: `http://127.0.0.1:8000`

---
**Catatan untuk Penguji:**
Fitur *Sync API* dapat diakses dengan menekan tombol kuning **"Sync API"** di halaman utama. Script akan otomatis menyesuaikan format password (tahun 2 digit/4 digit) berdasarkan respon server saat itu.