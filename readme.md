# Aplikasi Manajemen Pegawai

Aplikasi manajemen pegawai berbasis web dengan fitur lengkap menggunakan PHP, MySQL, AdminLTE, dan Bootstrap 5.

## 🚀 Fitur Aplikasi

- ✅ Login dengan enkripsi MD5
- ✅ Dashboard dengan statistik
- ✅ CRUD Data Pegawai
- ✅ CRUD Data Jabatan
- ✅ Export PDF menggunakan TCPDF
- ✅ Notifikasi Pop-up (SweetAlert2)
- ✅ DataTables untuk pencarian dan sorting
- ✅ Responsive Design (AdminLTE + Bootstrap 5)
- ✅ Icon dari Bootstrap Icons & Font Awesome

## 📋 Requirement

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- XAMPP / LAMP / WAMP
- Web Browser modern

## 🛠️ Cara Instalasi

### 1. Download dan Extract

Download atau clone repository ini ke folder `htdocs` (jika menggunakan XAMPP):
```
C:\xampp\htdocs\aplikasi_pegawai
```

### 2. Install Composer Dependencies

Buka terminal/command prompt di folder aplikasi, kemudian jalankan:
```bash
composer require tecnickcom/tcpdf
```

Atau jika belum ada composer, download TCPDF manual dari: https://github.com/tecnickcom/TCPDF

Extract ke folder:
```
vendor/tecnickcom/tcpdf/
```

### 3. Buat Database

- Buka phpMyAdmin (http://localhost/phpmyadmin)
- Buat database baru dengan nama: `db_pegawai`
- Import file SQL atau jalankan query dari file `database/db_pegawai.sql`

### 4. Konfigurasi Database

Edit file `config/koneksi.php` jika perlu mengubah konfigurasi database:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_pegawai');
```

### 5. Jalankan Aplikasi

Buka browser dan akses:
```
http://localhost/aplikasi_pegawai/
```

### 6. Login

Default login:
- **Username:** admin
- **Password:** admin123

## 📁 Struktur Folder

```
aplikasi_pegawai/
├── assets/
│   ├── css/
│   │   └── style.css          # Custom CSS
│   ├── js/
│   │   └── script.js          # Custom JavaScript
│   └── img/                   # Folder untuk gambar
├── config/
│   └── koneksi.php            # Konfigurasi database
├── functions/
│   ├── cetak_pdf.php          # Generate PDF
│   ├── pegawai_functions.php  # Fungsi CRUD pegawai
│   └── jabatan_functions.php  # Fungsi CRUD jabatan
├── pages/
│   ├── dashboard.php          # Halaman dashboard
│   ├── data_pegawai.php       # Halaman data pegawai
│   └── data_jabatan.php       # Halaman data jabatan
├── vendor/
│   └── tecnickcom/
│       └── tcpdf/             # Library TCPDF
├── database/
│   └── db_pegawai.sql         # File SQL database
├── index.php                  # Main layout (AdminLTE)
├── login.php                  # Halaman login
├── logout.php                 # Proses logout
└── README.md                  # Dokumentasi
```

## 🎨 Teknologi yang Digunakan

- **Backend:** PHP 7.4+ & MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Framework CSS:** Bootstrap 5 & AdminLTE 3
- **Icons:** Font Awesome 6 & Bootstrap Icons
- **Notification:** SweetAlert2
- **DataTables:** jQuery DataTables
- **PDF Generator:** TCPDF
- **Security:** MD5 Hash, SQL Injection Prevention

## 📊 Fitur Detail

### 1. Login System
- Autentikasi dengan username dan password
- Password dienkripsi dengan MD5
- Session management
- Auto redirect jika sudah login

### 2. Dashboard
- Total pegawai
- Total jabatan
- Pegawai baru bulan ini
- Daftar pegawai terbaru
- Statistik dalam bentuk card

### 3. Data Pegawai
- Tambah pegawai baru
- Edit data pegawai
- Hapus pegawai
- Pencarian dan sorting (DataTables)
- Export ke PDF
- Validasi NIP unik

### 4. Data Jabatan
- Tambah jabatan
- Edit jabatan
- Hapus jabatan (dengan validasi relasi)
- Modal form (Bootstrap)

### 5. Export PDF
- Laporan data pegawai lengkap
- Format landscape A4
- Header dan footer otomatis
- Timestamp cetak
- Tanda tangan

### 6. Notifikasi
- Pop-up notifikasi (SweetAlert2)
- Alert berhasil/gagal
- Auto-hide setelah 3 detik
- Icon yang sesuai

## 🔒 Keamanan

- Password di-hash dengan MD5
- Escape input untuk mencegah SQL Injection
- Session validation
- Protected pages (cek login)

## 🐛 Troubleshooting

### Error: "Call to undefined function"
Pastikan PHP extension sudah aktif di `php.ini`:
- extension=mysqli
- extension=pdo_mysql

### Error: "Class 'TCPDF' not found"
Install TCPDF via composer atau download manual dan extract ke folder `vendor/`

### Database connection failed
Periksa konfigurasi di `config/koneksi.php`:
- Host, username, password, dan nama database

### Page tidak ditemukan (404)
Pastikan mod_rewrite Apache sudah aktif

## 📝 Catatan

- Untuk production, gunakan password hash yang lebih aman (bcrypt/argon2)
- Backup database secara berkala
- Ubah default password admin setelah instalasi
- Sesuaikan permission folder upload jika menambahkan fitur upload

## 👨‍💻 Developer

**Copyright © 2024 Kejuruan (WH)**

## 📞 Support

Jika ada pertanyaan atau menemukan bug, silakan buat issue di repository ini.

---

**Selamat menggunakan Aplikasi Manajemen Pegawai!** 🎉