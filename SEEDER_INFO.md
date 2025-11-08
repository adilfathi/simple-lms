# Informasi Seeder

## 📋 Seeder yang Tersedia

### 1. UserSeeder
Seeder ini membuat user admin dan peserta untuk testing.

**User yang Dibuat:**
- **Admin:**
  - Email: `admin@lms.test`
  - Password: `password`
  - Role: `admin`

- **Peserta (3 user):**
  - Email: `peserta1@lms.test` / Password: `password`
  - Email: `peserta2@lms.test` / Password: `password`
  - Email: `peserta3@lms.test` / Password: `password`
  - Role: `peserta`

### 2. MateriSeeder
Seeder ini membuat 6 contoh materi pembelajaran.

**Materi yang Dibuat:**
1. **Pengenalan Laravel** (Published)
2. **Dasar-dasar Vue.js** (Published)
3. **Inertia.js dengan Laravel** (Published)
4. **Database Migration di Laravel** (Published)
5. **Authentication dan Authorization** (Published)
6. **Materi Draft - Coming Soon** (Draft/Unpublished)

## 🚀 Cara Menggunakan

### Menjalankan Semua Seeder
```bash
php artisan db:seed
```

### Menjalankan Seeder Spesifik
```bash
# Hanya UserSeeder
php artisan db:seed --class=UserSeeder

# Hanya MateriSeeder
php artisan db:seed --class=MateriSeeder
```

### Refresh Database + Seed
```bash
# Hapus semua data dan jalankan migration + seeder
php artisan migrate:fresh --seed
```

## 🔐 Login Credentials

### Admin
- **Email:** admin@lms.test
- **Password:** password
- **Akses:** 
  - Dapat mengelola semua materi
  - Dapat melihat semua materi (termasuk draft)
  - Dapat membuat, mengedit, dan menghapus materi

### Peserta
- **Email:** peserta1@lms.test
- **Password:** password
- **Akses:**
  - Dapat melihat materi yang published
  - Dapat menandai materi sebagai selesai
  - Tidak dapat mengelola materi

## 📝 Catatan

1. **Password:** Semua user menggunakan password `password` untuk kemudahan testing
2. **Email Verification:** Semua user sudah terverifikasi (`email_verified_at` sudah di-set)
3. **Materi Draft:** Materi dengan status `is_published = false` hanya dapat dilihat oleh admin

## 🔄 Reset Database

Jika Anda ingin menghapus semua data dan menjalankan seeder lagi:

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
1. Menghapus semua tabel
2. Menjalankan semua migration dari awal
3. Menjalankan semua seeder

## 📊 Verifikasi

Untuk memverifikasi data yang sudah di-seed:

```bash
php artisan tinker
```

Kemudian jalankan:
```php
// Cek jumlah user
App\Models\User::count();

// Cek user admin
App\Models\User::where('role', 'admin')->get();

// Cek user peserta
App\Models\User::where('role', 'peserta')->get();

// Cek jumlah materi
App\Models\Materi::count();

// Cek materi yang published
App\Models\Materi::where('is_published', true)->count();

// Cek materi draft
App\Models\Materi::where('is_published', false)->count();
```

## 🎯 Testing

Setelah menjalankan seeder, Anda dapat:

1. **Login sebagai Admin:**
   - Akses `/admin/materi` untuk mengelola materi
   - Akses `/materi` untuk melihat daftar materi

2. **Login sebagai Peserta:**
   - Akses `/materi` untuk melihat daftar materi yang published
   - Klik materi untuk membaca
   - Tandai materi sebagai selesai

3. **Test Role-based Access:**
   - Coba akses `/admin/materi` sebagai peserta (harusnya diblokir)
   - Coba akses `/admin/materi` sebagai admin (harusnya bisa)

---

**Selamat Testing! 🎉**

