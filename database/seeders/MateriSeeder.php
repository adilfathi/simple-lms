<?php

namespace Database\Seeders;

use App\Models\Materi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MateriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $materis = [
            [
                'title' => 'Pengenalan Laravel',
                'slug' => 'pengenalan-laravel',
                'content' => '
                    <h2>Apa itu Laravel?</h2>
                    <p>Laravel adalah framework PHP yang populer dan powerful untuk membangun aplikasi web modern. Framework ini menyediakan berbagai fitur yang memudahkan pengembangan aplikasi.</p>
                    
                    <h3>Fitur-fitur Laravel:</h3>
                    <ul>
                        <li><strong>Eloquent ORM:</strong> Sistem ORM yang intuitif dan mudah digunakan</li>
                        <li><strong>Routing:</strong> Sistem routing yang fleksibel dan powerful</li>
                        <li><strong>Middleware:</strong> Untuk menangani request sebelum mencapai controller</li>
                        <li><strong>Blade Templating:</strong> Template engine yang powerful</li>
                        <li><strong>Migration:</strong> Version control untuk database schema</li>
                    </ul>
                    
                    <h3>Kenapa Memilih Laravel?</h3>
                    <p>Laravel menyediakan banyak fitur out-of-the-box yang membantu developer untuk membuat aplikasi dengan cepat dan efisien. Framework ini juga memiliki komunitas yang besar dan dokumentasi yang lengkap.</p>
                ',
                'is_published' => true,
            ],
            [
                'title' => 'Dasar-dasar Vue.js',
                'slug' => 'dasar-dasar-vue-js',
                'content' => '
                    <h2>Pengenalan Vue.js</h2>
                    <p>Vue.js adalah framework JavaScript progresif untuk membangun user interface. Vue.js dirancang untuk dapat diadopsi secara bertahap, dan dapat digunakan untuk berbagai kebutuhan dari library sederhana hingga framework yang lengkap.</p>
                    
                    <h3>Konsep Dasar Vue.js:</h3>
                    <ul>
                        <li><strong>Reactive Data:</strong> Data yang berubah secara otomatis akan memperbarui tampilan</li>
                        <li><strong>Components:</strong> Membuat komponen yang dapat digunakan kembali</li>
                        <li><strong>Directives:</strong> v-if, v-for, v-bind, dll untuk manipulasi DOM</li>
                        <li><strong>Computed Properties:</strong> Untuk menghitung nilai yang bergantung pada data reactive</li>
                        <li><strong>Lifecycle Hooks:</strong> Untuk menjalankan kode pada tahap tertentu</li>
                    </ul>
                    
                    <h3>Contoh Sederhana:</h3>
                    <pre><code>&lt;div id="app"&gt;
  {{ message }}
&lt;/div&gt;

&lt;script&gt;
  var app = new Vue({
    el: \'#app\',
    data: {
      message: \'Hello Vue!\'
    }
  })
&lt;/script&gt;</code></pre>
                ',
                'is_published' => true,
            ],
            [
                'title' => 'Inertia.js dengan Laravel',
                'slug' => 'inertia-js-dengan-laravel',
                'content' => '
                    <h2>Mengapa Inertia.js?</h2>
                    <p>Inertia.js memungkinkan Anda untuk membangun aplikasi single-page (SPA) tanpa memerlukan API. Dengan Inertia, Anda dapat menggunakan komponen Vue, React, atau Svelte langsung dengan Laravel backend.</p>
                    
                    <h3>Keuntungan Inertia.js:</h3>
                    <ul>
                        <li><strong>Tanpa API:</strong> Tidak perlu membuat API endpoints terpisah</li>
                        <li><strong>Server-side Routing:</strong> Routing ditangani oleh Laravel</li>
                        <li><strong>Shared State:</strong> State dapat dibagi antara server dan client</li>
                        <li><strong>Form Handling:</strong> Form handling yang mudah dan intuitif</li>
                        <li><strong>Partial Reloads:</strong> Hanya memuat data yang diperlukan</li>
                    </ul>
                    
                    <h3>Cara Kerja:</h3>
                    <p>Ketika user mengklik link atau submit form, Inertia membuat request AJAX ke server Laravel. Server mengembalikan komponen Vue/React sebagai response, dan Inertia mengganti halaman tanpa reload penuh.</p>
                ',
                'is_published' => true,
            ],
            [
                'title' => 'Database Migration di Laravel',
                'slug' => 'database-migration-di-laravel',
                'content' => '
                    <h2>Mengenal Migration</h2>
                    <p>Migration adalah cara Laravel untuk mengelola perubahan struktur database. Dengan migration, Anda dapat version control schema database dan berbagi perubahan dengan tim dengan mudah.</p>
                    
                    <h3>Membuat Migration:</h3>
                    <pre><code>php artisan make:migration create_users_table</code></pre>
                    
                    <h3>Menjalankan Migration:</h3>
                    <pre><code>php artisan migrate</code></pre>
                    
                    <h3>Rollback Migration:</h3>
                    <pre><code>php artisan migrate:rollback</code></pre>
                    
                    <h3>Best Practices:</h3>
                    <ul>
                        <li>Beri nama migration yang deskriptif</li>
                        <li>Gunakan timestamps pada tabel</li>
                        <li>Tambahkan index pada kolom yang sering di-query</li>
                        <li>Gunakan foreign key constraints</li>
                    </ul>
                ',
                'is_published' => true,
            ],
            [
                'title' => 'Authentication dan Authorization',
                'slug' => 'authentication-dan-authorization',
                'content' => '
                    <h2>Perbedaan Authentication dan Authorization</h2>
                    <p><strong>Authentication</strong> adalah proses verifikasi identitas user (siapa Anda?), sedangkan <strong>Authorization</strong> adalah proses menentukan apa yang boleh dilakukan user (apa yang boleh Anda lakukan?).</p>
                    
                    <h3>Authentication di Laravel:</h3>
                    <p>Laravel menyediakan sistem authentication yang lengkap melalui Laravel Breeze, Jetstream, atau manual setup. Sistem ini mencakup:</p>
                    <ul>
                        <li>User registration</li>
                        <li>Login dan logout</li>
                        <li>Password reset</li>
                        <li>Email verification</li>
                        <li>Remember me functionality</li>
                    </ul>
                    
                    <h3>Authorization di Laravel:</h3>
                    <p>Laravel menyediakan beberapa cara untuk authorization:</p>
                    <ul>
                        <li><strong>Gates:</strong> Untuk autorisasi sederhana berdasarkan action</li>
                        <li><strong>Policies:</strong> Untuk autorisasi yang lebih kompleks berdasarkan model</li>
                        <li><strong>Middleware:</strong> Untuk memfilter request berdasarkan role atau permission</li>
                    </ul>
                ',
                'is_published' => true,
            ],
            [
                'title' => 'Materi Draft - Coming Soon',
                'slug' => 'materi-draft-coming-soon',
                'content' => '
                    <h2>Materi Ini Masih Dalam Tahap Pengembangan</h2>
                    <p>Materi ini belum dipublikasikan dan hanya dapat dilihat oleh admin. Konten akan segera tersedia.</p>
                ',
                'is_published' => false,
            ],
        ];

        foreach ($materis as $materi) {
            Materi::create($materi);
        }

        $this->command->info('Materi seeder berhasil dijalankan!');
        $this->command->info('Total materi yang dibuat: ' . count($materis));
        $this->command->info('Materi yang published: ' . collect($materis)->where('is_published', true)->count());
    }
}
