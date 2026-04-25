# Sistem Ujian Online - PHP 8.1 OOP

Sistem ujian online berbasis web yang dibangun dengan PHP 8.1 menggunakan pendekatan Object-Oriented Programming (OOP).

## 📁 Struktur Folder

```
ujian-online/
├── config/              # Konfigurasi aplikasi
│   └── config.php       # Database & app config
├── controllers/         # Controller (MVC Pattern)
│   ├── AuthController.php
│   ├── DashboardController.php
│   └── ExamController.php
├── core/                # Core classes
│   ├── Auth.php         # Authentication helper
│   ├── Database.php     # Database connection (Singleton)
│   └── Session.php      # Session helper
├── models/              # Model (Business Logic)
│   ├── Exam.php
│   ├── ExamAttempt.php
│   ├── Question.php
│   └── User.php
├── views/               # View templates
│   ├── auth/            # Login & Register
│   ├── dashboard/       # Admin & Student dashboard
│   ├── exams/           # Exam management
│   ├── questions/       # Question management
│   ├── student/         # Student exam views
│   └── layouts/         # Layout templates
├── assets/              # Static files
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
├── database/            # Database schema
│   └── schema.sql
└── index.php            # Main entry point (Router)
```

## 🚀 Fitur

### Admin
- ✅ Login/Register
- ✅ Dashboard dengan statistik
- ✅ Kelola ujian (CRUD)
- ✅ Kelola soal pilihan ganda
- ✅ Publikasi ujian
- ✅ Lihat hasil ujian siswa

### Siswa
- ✅ Registrasi akun
- ✅ Login
- ✅ Lihat ujian tersedia
- ✅ Kerjakan ujian dengan timer
- ✅ Submit jawaban
- ✅ Lihat hasil/nilai ujian

## 📋 Persyaratan

- PHP 8.1 atau lebih tinggi
- MySQL/MariaDB
- Web Server (Apache/Nginx)

## ⚙️ Instalasi

### 1. Clone atau download project ini

### 2. Buat database
```bash
mysql -u root -p < database/schema.sql
```

Atau import manual file `database/schema.sql` melalui phpMyAdmin

### 3. Konfigurasi database
Edit file `config/config.php`:
```php
'db' => [
    'host' => 'localhost',
    'dbname' => 'ujian_online',
    'username' => 'root',
    'password' => '',  // Sesuaikan dengan password MySQL Anda
]
```

### 4. Akses aplikasi
Buka browser dan akses: `http://localhost/ujian-online`

## 👤 Default Login

**Admin:**
- Username: `admin`
- Password: `admin123`

**Siswa:**
- Username: `student`
- Password: `student123`

## 🏗️ Arsitektur

Aplikasi ini menggunakan pattern **MVC (Model-View-Controller)**:

- **Model**: Menangani logika bisnis dan database operations
- **View**: Template HTML untuk menampilkan data
- **Controller**: Mengatur alur aplikasi, menerima input, dan memanggil model/view

### Core Classes

1. **Database** - Singleton pattern untuk koneksi database
2. **Session** - Helper untuk manajemen session PHP
3. **Auth** - Helper untuk authentication & authorization

## 📝 Penggunaan

### Menambah Ujian Baru (Admin)
1. Login sebagai admin
2. Klik "Kelola Ujian"
3. Klik "Tambah Ujian Baru"
4. Isi form dan tentukan status (Draft/Published)
5. Tambahkan soal-soal ujian

### Mengikuti Ujian (Siswa)
1. Login sebagai siswa
2. Klik "Ujian Tersedia"
3. Pilih ujian yang ingin dikerjakan
4. Jawab semua soal sebelum waktu habis
5. Submit jawaban untuk melihat nilai

## 🔒 Keamanan

- Password di-hash menggunakan `password_hash()` PHP
- Prepared statements untuk mencegah SQL Injection
- Session-based authentication
- Input validation dan sanitization

## 📄 License

Free to use for educational purposes.

---

Dibuat dengan ❤️ menggunakan PHP 8.1
