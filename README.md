# Belajar MVC PHP Sederhana

Proyek ini adalah implementasi kerangka kerja (framework) **MVC (Model-View-Controller)** sederhana menggunakan PHP Native. Tujuan dari proyek ini adalah untuk memahami konsep dasar bagaimana framework modern bekerja di balik layar, meliputi routing, controller, models, views, dan middleware.

## 📂 Struktur Direktori

Berikut adalah struktur folder proyek dan fungsinya:

```
belajar-mvc/
├── app/                    # Logika utama aplikasi
│   ├── Controllers/        # Mengatur alur logika (menghubungkan Model & View)
│   ├── Middleware/         # Penengah request (contoh: AuthMiddleware untuk cek login)
│   ├── Models/             # Berinteraksi dengan database (CRUD)
│   └── Views/              # Tampilan antarmuka (HTML/PHP)
│       ├── auth/           # View login/register
│       ├── home/           # View halaman utama
│       ├── layouts/        # Template utama (header, footer)
│       └── user/           # View manajemen user
├── bootstrap/
│   └── app.php             # Bootstrapping: Autoloader class & insialisasi App
├── config/
│   └── config.php          # Konfigurasi database & base URL
├── core/                   # Inti framework (Core System)
│   ├── App.php             # Kelas utama untuk menjalankan aplikasi
│   ├── Controller.php      # Base Controller (parent class semua controller)
│   └── Router.php          # Mengatur URL routing ke Controller yang tepat4
├── public/                 # Folder yang diakses publik
│   └── index.php           # Entry point (Pintu masuk utama aplikasi)
└── README.md
```

## ⚙️ Alur Kerja (Request Lifecycle)

Bagaimana aplikasi ini memproses permintaan dari pengguna? Berikut adalah alurnya:

1.  **Entry Point (`public/index.php`)**
    *   Setiap request pertama kali masuk ke file ini.
    *   `session_start()` dijalankan untuk manajemen sesi login.
    *   Memuat file bootstrapping.

2.  **Bootstrapping (`bootstrap/app.php`)**
    *   Memuat file konfigurasi (`config/config.php`).
    *   Mendaftarkan **Autoloader**: Fungsi ini otomatis memanggil file class (Controller, Model, Core) saat dibutuhkan, sehingga tidak perlu `require` manual di setiap file.
    *   Menginisialisasi class `App` dan menjalankannya (`$app->run()`).

3.  **Inisialisasi Aplikasi (`core/App.php`)**
    *   Method `run()` membuat instance baru dari `Router` dan memanggil method `dispatch()`.

4.  **Routing (`core/Router.php`)**
    *   Mengambil URL dari query string `$_GET['url']`.
    *   Memecah URL menjadi komponen: `Controller`, `Method`, dan `Parameter`.
        *   Contoh URL: `users/edit/1`
        *   Controller: `UsersController`
        *   Method: `edit`
        *   Param: `1`
    *   **Custom Routes**: Menangani rute khusus seperti `/login`, `/register`, `/logout`.
    *   **Default Routes**: Mencari file controller di `app/Controllers/`. Jika ditemukan, controller diinstansiasi dan method dipanggil.

5.  **Controller & Middleware (`app/Controllers/*`)**
    *   Controller dipanggil oleh Router.
    *   **Middleware**: Di dalam constructor atau method controller, `AuthMiddleware` sering dipanggil untuk mengecek apakah user sudah login atau admin.
    *   Controller memanggil **Model** untuk mengambil/menyimpan data.
    *   Controller memanggil method `view()` untuk menampilkan halaman.

6.  **Model (`app/Models/*`)**
    *   Menggunakan `mysqli` untuk berinteraksi dengan database (SELECT, INSERT, UPDATE, DELETE).
    *   Mengembalikan data ke Controller.

7.  **View (`app/Views/*`)**
    *   Dipanggil via `core/Controller.php`.
    *   Menerima data dari Controller dan merender HTML.
    *   Menggunakan layout utama (`layouts/main.php`) agar tampilan konsisten.

## 🚀 Fitur Utama

*   **MVC Architecture**: Pemisahan logic (Controller), data (Model), dan tampilan (View).
*   **Custom Routing**: URL bersih (Clean URL) tanpa `.php` di akhir.
*   **Autoloading**: Tidak perlu include class manual.
*   **Database Wrapper**: Model sederhana menggunakan MySQLi Prepared Statements (aman dari SQL Injection).
*   **Authentication**: Login, Register, Logout dengan hashing password (`password_hash`).
*   **Middleware**: Proteksi halaman (hanya bisa diakses login/admin).
*   **CRUD User**: Create, Read, Update, Delete data user dengan validasi role.

## 🛠️ Cara Instalasi & Menjalankan

1.  **Konfigurasi Database**
    *   Buat database MySQL baru, misal: `belajar_mvc`.
    *   Import tabel `users`:
        ```sql
        CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100),
            email VARCHAR(100) UNIQUE,
            password VARCHAR(255),
            role ENUM('admin', 'user') DEFAULT 'user'
        );
        ```
    *   Sesuaikan `config/config.php`:
        ```php
        define("DB_HOST", "localhost");
        define("DB_USER", "root");
        define("DB_PASS", "");
        define("DB_NAME", "belajar_mvc");
        ```

2.  **Menjalankan Aplikasi**
    *   Pastikan server Apache/Nginx mengarah ke folder `public/`.
    *   Atau gunakan PHP Built-in Server (untuk dev):
        ```bash
        cd public
        php -S localhost:8000
        ```
    *   Buka browser di `http://localhost:8000`.

---
*Dibuat untuk tujuan belajar Arsitektur Aplikasi Web.*
