# Sistem Manajemen Menu Kantin Sekolah

Aplikasi web untuk mengelola menu makanan dan minuman kantin sekolah dengan sistem multi-user (penjual).

## Fitur Utama

- **Autentikasi**: Register dan Login untuk penjual kantin
- **Dashboard**: Ringkasan statistik menu penjual
- **CRUD Menu**: Tambah, lihat, edit, dan hapus menu
- **Filter Data**: Setiap penjual hanya melihat menu miliknya
- **Keamanan**: Data terlindungi dengan user_id validation
- **Laporan**: Cetak laporan daftar menu
- **Responsive**: Tampilan mobile-friendly dengan Bootstrap 5

## Teknologi

- PHP Native
- MySQL/MariaDB
- Bootstrap 5
- PDO untuk database connection

## Instalasi

### 1. Persiapan Database

```bash
# Buka phpMyAdmin atau MySQL client
# Import file database.sql
```

Atau jalankan query manual:

```sql
CREATE DATABASE kantin_sekolah;
USE kantin_sekolah;

-- Lihat file database.sql untuk struktur lengkap
```

### 2. Konfigurasi Database

Edit file `config/database.php` sesuai setting MySQL Anda:

```php
$host = 'localhost';
$dbname = 'kantin_sekolah';
$username = 'root';
$password = '';
```

### 3. Akses Aplikasi

Buka browser dan akses:
```
http://localhost/Kantin/
```

## Akun Testing

**Penjual A:**
- Email: penjuala@kantin.com
- Password: password123

**Penjual B:**
- Email: penjualb@kantin.com
- Password: password123

## Struktur Database

### Tabel `users`
- id (PK)
- name
- email (unique)
- password (hashed)
- created_at
- updated_at

### Tabel `menu`
- id (PK)
- user_id (FK ke users)
- nama_menu
- kategori_menu
- harga
- stok
- status_menu
- deskripsi
- tanggal_input
- created_at
- updated_at

## Fitur Keamanan

1. **Password Hashing**: Menggunakan `password_hash()` PHP
2. **Session Management**: User ID disimpan di session
3. **Data Isolation**: Query selalu filter berdasarkan `user_id`
4. **Access Control**: Edit/hapus hanya untuk data milik user
5. **SQL Injection Prevention**: Menggunakan prepared statements PDO

## Struktur Folder

```
Kantin/
├── assets/
│   ├── css/
│   └── js/
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── config/
│   └── database.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── auth_check.php
├── menu/
│   ├── index.php
│   ├── create.php
│   ├── store.php
│   ├── edit.php
│   ├── update.php
│   └── delete.php
├── laporan/
│   └── menu_print.php
├── dashboard.php
├── index.php
├── database.sql
└── README.md
```

## Cara Penggunaan

### 1. Register
- Akses halaman register
- Isi nama, email, password
- Email harus unik

### 2. Login
- Masukkan email dan password
- Redirect ke dashboard

### 3. Dashboard
- Lihat ringkasan total menu
- Lihat 5 menu terbaru

### 4. Kelola Menu
- **Tambah**: Klik tombol "Tambah Menu Baru"
- **Edit**: Klik icon pensil pada menu
- **Hapus**: Klik icon trash dengan konfirmasi

### 5. Laporan
- Akses menu "Laporan Menu"
- Klik tombol "Cetak Laporan"
- Gunakan Ctrl+P atau Cmd+P untuk print

## Testing Keamanan

Untuk menguji keamanan data isolation:

1. Login sebagai Penjual A
2. Tambah beberapa menu
3. Catat ID menu (misal: id=5)
4. Logout
5. Login sebagai Penjual B
6. Coba akses URL: `menu/edit.php?id=5`
7. Sistem akan menolak akses (redirect atau error)

## Screenshot Aplikasi

1. **Halaman Login**: Form login dengan validasi
2. **Dashboard**: Kartu statistik dan tabel menu terbaru
3. **Kelola Menu**: Tabel CRUD dengan aksi edit/hapus
4. **Form Tambah/Edit**: Form lengkap dengan validasi
5. **Laporan**: Tabel menu siap cetak

## Kriteria Penilaian

- ✅ Desain database (10%)
- ✅ Relasi database (10%)
- ✅ Register (10%)
- ✅ Login dan logout (10%)
- ✅ Dashboard (10%)
- ✅ CRUD (20%)
- ✅ Filter data user (10%)
- ✅ Keamanan akses (10%)
- ✅ Laporan (5%)
- ✅ UI/UX (5%)

**Total: 100%**

## Catatan Penting

1. Setiap penjual hanya dapat melihat dan mengelola menu miliknya sendiri
2. Password wajib menggunakan hash (bcrypt/argon2)
3. Email harus unique (tidak boleh duplikat)
4. Semua halaman utama dilindungi dengan auth check
5. Tampilan responsive untuk mobile dan desktop

## Lisensi

Project ini dibuat untuk keperluan praktik LKS Web Teknologi

## Kontak

Untuk pertanyaan atau bantuan, silakan hubungi developer.

---

**Dibuat dengan ❤️ untuk LKS Kabupaten Subang - Bidang Lomba Web Teknologi**
