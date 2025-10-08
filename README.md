# E-Learning Kampus

Platform pembelajaran online untuk manajemen perkuliahan, dibuat dengan Laravel dan AdminLTE.

## Teknologi

- Laravel 12.32.5 & PHP 8.4.11
- PostgreSQL
- AdminLTE, Bootstrap & Tailwind CSS
- Larapex Charts untuk visualisasi data
- Spatie Permission untuk role management

## Fitur Utama

### Untuk Dosen

- Kelola mata kuliah dan materi pembelajaran
- Buat dan nilai tugas mahasiswa
- Lihat statistik pengumpulan dan nilai
- Dashboard dengan grafik interaktif

### Untuk Mahasiswa

- Akses materi kuliah
- Upload tugas sebelum deadline
- Lihat nilai dan feedback
- Forum diskusi per mata kuliah

## Instalasi

### Kebutuhan Sistem

- PHP 8.4 atau lebih tinggi
- PostgreSQL
- Composer
- Node.js & NPM

### Langkah Instalasi

Clone repository dan masuk ke direktori:

```bash
git clone <repository-url>
cd e-learning-kampus
```

Install semua dependencies:

```bash
composer install
npm install
```

Setup environment:

```bash
cp .env.example .env
php artisan key:generate
```

Atur konfigurasi database di file `.env`:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=elearning_db
DB_USERNAME=your_username
DB_PASSWORD=your_password

FILESYSTEM_DISK=public
```

Jalankan migration dan seeder:

```bash
php artisan migrate:fresh --seed
```

Buat symbolic link untuk storage:

```bash
php artisan storage:link
```

Build assets frontend:

```bash
npm run build
```

Jalankan aplikasi:

```bash
php artisan serve
```

Buka browser dan akses `http://localhost:8000`

## Akun Default

Login dengan akun berikut untuk testing:

**Dosen:**

- Email: dosen@teacher.com
- Password: password

**Mahasiswa:**

- Email: mahasiswa@student.com
- Password: password

## Struktur Database

Aplikasi ini menggunakan beberapa tabel utama:

- `users` - Data pengguna (dosen & mahasiswa)
- `courses` - Mata kuliah
- `materies` - Materi pembelajaran
- `assignments` - Tugas
- `submissions` - Pengumpulan tugas
- `discussions` & `replies` - Forum diskusi

Role dan permission dikelola menggunakan Spatie Laravel Permission.
