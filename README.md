<!-- <p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT). -->

# Portal Management ITSA

**Portal Management ITSA** merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan administrasi kegiatan ITSA (Indeks Tata Kelola Sistem Elektronik) di lingkungan Dinas Komunikasi dan Informatika Provinsi Jawa Timur.

Aplikasi ini dirancang untuk mempermudah proses pengelolaan data pengajuan, dokumen persyaratan, temuan, serta jadwal kegiatan asesmen ITSA secara terpusat dan terstruktur. Dengan adanya sistem ini, pengelolaan administrasi yang sebelumnya dilakukan secara manual menggunakan spreadsheet dapat dilakukan melalui sebuah platform berbasis web.

## Latar Belakang

Pengelolaan administrasi kegiatan ITSA membutuhkan pencatatan dan pengorganisasian data yang sistematis, terutama dalam hal pengelolaan pengajuan dari Organisasi Perangkat Daerah (OPD), dokumentasi, serta penjadwalan kegiatan asesmen.

Sebelumnya, proses pengelolaan data masih memanfaatkan spreadsheet sehingga pengelolaan informasi dan pemantauan kegiatan belum terintegrasi dalam satu sistem.

Oleh karena itu, dikembangkan Portal Management ITSA sebagai solusi digital untuk membantu administrator dalam mengelola data administrasi ITSA serta memudahkan OPD dalam memantau informasi pengajuan dan dokumen yang berkaitan dengan kegiatan tersebut.

## Tujuan Pengembangan

- Mendigitalisasi pengelolaan administrasi kegiatan ITSA.
- Memusatkan pengelolaan data pengajuan dan dokumen dalam satu platform.
- Mempermudah pengelolaan dan pemantauan jadwal kegiatan asesmen.
- Memfasilitasi pengelolaan data antara Admin ITSA dan OPD.
- Meningkatkan efisiensi dan keteraturan administrasi kegiatan ITSA.

## Fitur Utama

### 1. Authentication & Role Management
- Login dan autentikasi pengguna.
- Pengelolaan hak akses berdasarkan role.
- Pemisahan akses antara Admin ITSA dan OPD.

### 2. Dashboard
- Menampilkan ringkasan informasi pengelolaan ITSA.
- Menyajikan informasi data pengajuan dan aktivitas administrasi.
- Memberikan gambaran umum mengenai data yang dikelola sistem.

### 3. Management Pengajuan
- Mengelola data pengajuan kegiatan ITSA.
- Mencatat informasi OPD dan aplikasi yang diajukan.
- Mengelola status pengajuan.
- Memantau informasi pengajuan secara terstruktur.

### 4. Management Dokumen
- Mengelola dokumen yang berkaitan dengan pengajuan ITSA.
- Mengunggah dan menyimpan dokumen persyaratan.
- Mempermudah pencarian dan pengorganisasian dokumen.

### 5. Management Temuan
- Mengelola data temuan hasil kegiatan asesmen.
- Menambahkan informasi temuan.
- Mengelola status temuan sebagai bagian dari dokumentasi tindak lanjut.

### 6. Management Jadwal
- Mengelola jadwal kegiatan asesmen ITSA.
- Menampilkan informasi jadwal kegiatan.
- Mempermudah administrator dalam mengatur agenda kegiatan.

## Role Pengguna

Sistem memiliki dua jenis pengguna dengan hak akses yang berbeda:

| Role | Deskripsi |
|---|---|
| Super Admin | Mengelola data pengajuan, dokumen, temuan, jadwal, serta administrasi sistem, dan kelola user. |
| Admin | Mengelola data pengajuan, dokumen, temuan, jadwal, serta administrasi sistem. |
| OPD | Mengakses informasi pengajuan dan dokumen yang berkaitan dengan OPD masing-masing. |

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3 | Bahasa pemrograman backend |
| Laravel 13 | Backend framework |
| PostgreSQL | Relational Database Management System |
| HTML | Struktur halaman web |
| CSS | Styling antarmuka |
| JavaScript | Interaktivitas halaman web |
| Bootstrap | Framework antarmuka pengguna |
| Composer | Dependency management PHP |
| NPM | Dependency management frontend |

## Arsitektur Sistem

Aplikasi dikembangkan menggunakan framework Laravel dengan pendekatan Model-View-Controller (MVC).

- **Model:** Mengelola representasi data dan interaksi dengan database PostgreSQL.
- **View:** Menampilkan antarmuka aplikasi kepada pengguna.
- **Controller:** Mengelola alur proses bisnis dan menghubungkan Model dengan View.

## Database

Sistem menggunakan PostgreSQL sebagai basis data relasional untuk menyimpan informasi yang dibutuhkan aplikasi.

Beberapa entitas utama yang digunakan meliputi:

- **Users:** Menyimpan informasi pengguna sistem.
- **Roles:** Menyimpan informasi hak akses pengguna.
- **Ajuan:** Menyimpan informasi pengajuan kegiatan ITSA.
- **Temuan:** Menyimpan informasi temuan kegiatan ITSA.
- **Dokumen:** Menyimpan informasi dokumen yang berkaitan dengan pengajuan.

## Instalasi dan Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan project secara lokal.

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/portal-management-itsa.git
```

Masuk ke direktori project:

```bash
cd portal-management-itsa
```

### 2. Install Dependencies

Install dependency PHP:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Jalankan Migration

```bash
php artisan migrate
```

### 5. Jalankan Aplikasi

Jalankan development server Laravel:

```bash
php artisan serve
```

Jalankan frontend development server:

```bash
npm run dev
```

Akses aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Struktur Project

Struktur direktori utama Laravel:

```text
portal-management-itsa/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── package.json
```

## Pengembangan Selanjutnya

Beberapa pengembangan yang dapat dilakukan untuk meningkatkan fungsionalitas aplikasi:

- Pengembangan notifikasi untuk informasi pengajuan dan jadwal.
- Peningkatan fitur pelaporan administrasi.
- Pengembangan pemantauan tindak lanjut temuan.

## Developer

**Developed by:** [Brayn Firmana Yuwono]

**Project:** Portal Management ITSA

**Instansi:** Dinas Komunikasi dan Informatika Provinsi Jawa Timur

**Bidang:** Persandian

---

*Project ini dikembangkan sebagai bagian dari kegiatan Praktik Kerja Lapangan (PKL) untuk mendukung digitalisasi pengelolaan administrasi kegiatan ITSA.*