# Simple LMS - Dokumentasi Setup

## 📋 Ringkasan

Sistem Simple LMS telah berhasil diimplementasikan dengan fitur-fitur berikut:

### ✅ Fitur yang Telah Diimplementasikan

1. **Role & Otorisasi**
   - 2 Role: `admin` dan `peserta`
   - Middleware `EnsureUserIsAdmin` untuk proteksi route admin
   - Gates: `is-admin`, `is-peserta`, `manage-materi`
   - Method helper: `isAdmin()`, `isPeserta()` di model User

2. **Model Materi (Blog)**
   - Migrasi dengan kolom: `title`, `slug`, `content`, `is_published`
   - Auto-generate slug dari title
   - Route model binding menggunakan slug
   - Scope `published()` untuk filter materi yang dipublikasikan

3. **Progres Belajar**
   - Migrasi dengan kolom: `user_id`, `materi_id`, `is_completed`
   - Unique constraint: satu user hanya punya satu progress per materi
   - Method helper: `markAsCompleted()`, `markAsIncomplete()`

4. **Vue Components**
   - `/materi` - Daftar materi (public)
   - `/materi/{slug}` - Detail materi dengan tracking progres
   - `/admin/materi` - Kelola materi (admin only)
   - `/admin/materi/create` - Buat materi baru
   - `/admin/materi/{id}/edit` - Edit materi

## 🗄️ Struktur Database

### Tabel `users`
- `id` (primary key)
- `name`
- `email`
- `password`
- `role` (enum: 'admin', 'peserta') - **BARU**
- `email_verified_at`
- `timestamps`

### Tabel `materis`
- `id` (primary key)
- `title` (string)
- `slug` (string, unique)
- `content` (longText)
- `is_published` (boolean, default: false)
- `timestamps`

### Tabel `progres_belajars`
- `id` (primary key)
- `user_id` (foreign key -> users)
- `materi_id` (foreign key -> materis)
- `is_completed` (boolean, default: false)
- `timestamps`
- Unique constraint: (`user_id`, `materi_id`)

## 🛣️ Routes

### Public Routes
- `GET /materi` - Daftar materi yang published
- `GET /materi/{slug}` - Detail materi

### Authenticated Routes (Peserta)
- `POST /materi/{slug}/selesai` - Tandai materi sebagai selesai
- `POST /materi/{slug}/batal-selesai` - Tandai materi sebagai belum selesai

### Admin Routes (Admin Only)
- `GET /admin/materi` - Daftar semua materi
- `GET /admin/materi/create` - Form buat materi
- `POST /admin/materi` - Simpan materi baru
- `GET /admin/materi/{id}` - Detail materi (admin view)
- `GET /admin/materi/{id}/edit` - Form edit materi
- `PUT /admin/materi/{id}` - Update materi
- `DELETE /admin/materi/{id}` - Hapus materi

## 🔐 Cara Menggunakan

### 1. Setup User dengan Role

Setelah migrasi, Anda dapat mengatur role user melalui database:

```sql
-- Set user sebagai Admin
UPDATE users SET role = 'admin' WHERE id = 1;

-- Set user sebagai Peserta
UPDATE users SET role = 'peserta' WHERE id = 2;
```

Atau melalui Tinker:

```php
php artisan tinker

$user = User::find(1);
$user->role = 'admin';
$user->save();
```

### 2. Admin: Membuat Materi

1. Login sebagai user dengan role `admin`
2. Akses `/admin/materi`
3. Klik "Buat Materi Baru"
4. Isi form:
   - Judul Materi
   - Konten Materi (bisa menggunakan HTML)
   - Centang "Publikasikan materi ini" jika ingin langsung publish
5. Klik "Simpan Materi"

### 3. Peserta: Membaca Materi & Tracking Progres

1. Login sebagai user dengan role `peserta`
2. Akses `/materi` untuk melihat daftar materi
3. Klik materi yang ingin dibaca
4. Di halaman detail, klik "Tandai Selesai" setelah selesai membaca
5. Status akan berubah menjadi "Sudah Selesai"

### 4. Menggunakan Gates di Controller

```php
use Illuminate\Support\Facades\Gate;

// Cek apakah user adalah admin
if (Gate::allows('is-admin')) {
    // Logic untuk admin
}

// Cek apakah user adalah peserta
if (Gate::allows('is-peserta')) {
    // Logic untuk peserta
}
```

### 5. Menggunakan Middleware di Route

```php
Route::middleware(['auth', \App\Http\Middleware\EnsureUserIsAdmin::class])
    ->group(function () {
        // Routes hanya untuk admin
    });
```

## 📝 Contoh Kode

### Controller: Membuat Materi (Admin)

```php
// App\Http\Controllers\Admin\MateriController@store
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'is_published' => 'boolean',
    ]);

    $materi = Materi::create([
        'title' => $validated['title'],
        'content' => $validated['content'],
        'is_published' => $validated['is_published'] ?? false,
    ]);

    return redirect()->route('admin.materi.index')
        ->with('success', 'Materi berhasil dibuat!');
}
```

### Controller: Tracking Progres (Peserta)

```php
// App\Http\Controllers\ProgresBelajarController@markCompleted
public function markCompleted(Materi $materi): RedirectResponse
{
    if (!auth()->user()->isPeserta()) {
        abort(403, 'Hanya Peserta yang dapat menandai materi sebagai selesai.');
    }

    $progres = ProgresBelajar::firstOrCreate(
        [
            'user_id' => auth()->id(),
            'materi_id' => $materi->id,
        ],
        [
            'is_completed' => false,
        ]
    );

    $progres->markAsCompleted();

    return back()->with('success', 'Materi berhasil ditandai sebagai selesai!');
}
```

### Vue Component: Halaman Materi dengan Tracking

```vue
<!-- resources/js/Pages/Materi/Show.vue -->
<template>
    <div>
        <h1>{{ materi.title }}</h1>
        <div v-html="materi.content"></div>
        
        <!-- Tombol untuk Peserta -->
        <div v-if="isPeserta">
            <button 
                v-if="!isCompleted" 
                @click="markAsCompleted"
            >
                Tandai Selesai
            </button>
            <span v-else>Sudah Selesai</span>
        </div>
    </div>
</template>
```

## 🎨 Frontend (Vue/Inertia)

### Props yang Di-share ke Frontend

Melalui `HandleInertiaRequests`, setiap request akan menerima:

```javascript
{
  auth: {
    user: {
      id: number,
      name: string,
      email: string,
      role: 'admin' | 'peserta',
      is_admin: boolean,
      is_peserta: boolean
    } | null
  }
}
```

### Menggunakan di Vue Component

```vue
<script setup>
// Akses user info
const user = $page.props.auth.user;
const isAdmin = $page.props.auth.user?.is_admin;
const isPeserta = $page.props.auth.user?.is_peserta;
</script>
```

## 🚀 Next Steps

1. **Testing**: Buat user admin dan peserta untuk testing
2. **Styling**: Sesuaikan styling Vue components sesuai kebutuhan
3. **Rich Text Editor**: Pertimbangkan menggunakan rich text editor (seperti TinyMCE atau Quill) untuk content editor
4. **File Upload**: Tambahkan fitur upload gambar untuk materi
5. **Categories/Tags**: Tambahkan kategorisasi materi jika diperlukan
6. **Search**: Implementasikan pencarian materi
7. **Pagination**: Tambahkan pagination untuk daftar materi

## 📚 File yang Dibuat/Dimodifikasi

### Migrations
- `database/migrations/2025_11_08_161626_add_role_to_users_table.php`
- `database/migrations/2025_11_08_161716_create_materis_table.php`
- `database/migrations/2025_11_08_161718_create_progres_belajars_table.php`

### Models
- `app/Models/User.php` (modified)
- `app/Models/Materi.php` (new)
- `app/Models/ProgresBelajar.php` (new)

### Controllers
- `app/Http/Controllers/Admin/MateriController.php` (new)
- `app/Http/Controllers/MateriController.php` (new)
- `app/Http/Controllers/ProgresBelajarController.php` (new)

### Middleware
- `app/Http/Middleware/EnsureUserIsAdmin.php` (new)

### Providers
- `app/Providers/AuthServiceProvider.php` (new)

### Vue Components
- `resources/js/Pages/Materi/Index.vue` (new)
- `resources/js/Pages/Materi/Show.vue` (new)
- `resources/js/Pages/Admin/Materi/Index.vue` (new)
- `resources/js/Pages/Admin/Materi/Create.vue` (new)
- `resources/js/Pages/Admin/Materi/Edit.vue` (new)

### Routes
- `routes/web.php` (modified)

---

**Selamat! Sistem Simple LMS Anda siap digunakan! 🎉**

