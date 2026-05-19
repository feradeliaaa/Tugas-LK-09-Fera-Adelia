# CRUD Buku Digital Laravel

## Deskripsi Project
Project ini merupakan aplikasi CRUD Buku Digital berbasis Laravel yang menerapkan konsep MVC (Model View Controller), Migration, Eloquent ORM, validasi input, dan upload cover buku.

## Tujuan
Memenuhi tugas praktikum Laravel: implementasi CRUD sederhana terhubung database.

## Fitur
- Menampilkan daftar buku digital
- Menambah data buku
- Mengedit data buku
- Menghapus data buku
- Upload cover buku
- Validasi input
- Tampilan menggunakan Tailwind CSS

## Teknologi yang Digunakan
- Laravel 12
- PHP 8
- MySQL
- Tailwind CSS
- Laragon

## Struktur MVC

### Model
`app/Models/BukuDigital.php`

### Controller
`app/Http/Controllers/BukuDigitalController.php`

### View
- index.blade.php
- create.blade.php
- edit.blade.php

## Cara Menjalankan Project

### 1. Clone Repository
```bash
git clone https://github.com/feradeliaaa/Tugas-LK-09-Fera-Adelia.git
```

### 2. Masuk ke folder project
```bash
cd Tugas-LK-09-Fera-Adelia
```

### 3. Install dependency
```bash
composer install
```

### 4. Copy file environment
```bash
cp .env.example .env
```

### 5. Generate key
```bash
php artisan key:generate
```

### 6. Konfigurasi database
Edit file `.env`

```env
DB_DATABASE=crud_buku_digital
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Jalankan migration
```bash
php artisan migrate
```

### 8. Jalankan server
```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000/buku
```

## Screenshot Fitur
- Halaman daftar buku
- Form tambah buku
- Form edit buku
- Upload cover buku

## Author
**Nama:** Fera Adelia  
**Project:** CRUD Buku Digital Laravel