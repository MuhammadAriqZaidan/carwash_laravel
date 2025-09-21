## Carwash Booking Management App

Proyek ini adalah sebuah website CRUD untuk car-wash yang dikerjakan sebagai tantangan dari BWA

### Fitur Backend Utama:
- **Autentikasi & Otorisasi:** Login, Register, Logout.
- **CRUD Mobil:** User dapat menambah, melihat, mengedit, dan menghapus mobil milik mereka.
- **Nested Booking:** Fungsionalitas booking (CREATE) menggunakan **Route Model Binding** pada resource bersarang (`/cars/{car}/bookings`).
- **Manajemen Status Booking:** Aksi khusus (`POST /bookings/{id}/confirm`) untuk mengubah status booking dari 'pending' ke 'confirmed'.
- **Relasi Data:** Menggunakan relasi Eloquent (`$booking->car`) untuk menampilkan data.

### Cara Menjalankan Project:

1.  **Clone Repository:**
    ```bash
    git clone [LINK_REPO_ANDA]
    cd [NAMA_FOLDER]
    ```

2.  **Instal Dependensi:**
    ```bash
    composer install
    ```

3.  **Konfigurasi Environment:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    (Edit `.env` dengan kredensial database lokal Anda.)

4.  **Database & Seeding:**
    ```bash
    php artisan migrate:fresh --seed
    ```

5.  **Jalankan Server:**
    ```bash
    php artisan serve
    ```
    Aplikasi akan berjalan di `http://127.0.0.1:8000`.

### Akun Demo:
Gunakan halaman `/register` untuk membuat akun.
