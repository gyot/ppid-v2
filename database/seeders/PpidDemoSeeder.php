<?php

namespace Database\Seeders;

use App\Enums\MenuTarget;
use App\Enums\MenuType;
use App\Enums\PublicationStatus;
use App\Models\Category;
use App\Models\Document;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PpidDemoSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::query()->updateOrCreate(
            ['email' => 'admin@ppid-bpmpntb.test'],
            [
                'name' => 'Super Admin PPID',
                'phone' => '081234567890',
                'position' => 'Koordinator PPID',
                'bio' => 'Pengelola utama portal informasi publik PPID BPMP NTB.',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        $editor = User::query()->updateOrCreate(
            ['email' => 'editor@ppid-bpmpntb.test'],
            [
                'name' => 'Editor Konten PPID',
                'phone' => '081234567891',
                'position' => 'Editor Publikasi',
                'bio' => 'Mengelola berita, halaman profil, dan dokumen publik.',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        $superAdmin->syncRoles(['Super Admin']);
        $editor->syncRoles(['Editor']);

        $categories = collect([
            ['name' => 'Informasi Publik', 'slug' => 'informasi-publik', 'description' => 'Informasi publik terbaru dari PPID BPMP NTB.', 'color' => '#067ac1', 'is_active' => true, 'sort_order' => 1],
            ['name' => 'Regulasi', 'slug' => 'regulasi', 'description' => 'Dasar hukum dan regulasi terkait keterbukaan informasi.', 'color' => '#f9a703', 'is_active' => true, 'sort_order' => 2],
            ['name' => 'Laporan', 'slug' => 'laporan', 'description' => 'Laporan layanan dan akuntabilitas PPID.', 'color' => '#067ac1', 'is_active' => true, 'sort_order' => 3],
        ])->mapWithKeys(fn ($row) => [$row['slug'] => Category::query()->updateOrCreate(['slug' => $row['slug']], $row)]);

        $pages = [
            'profil-ppid' => [
                'title' => 'Profil PPID',
                'summary' => 'Gambaran umum PPID BPMP NTB.',
                'content_html' => '<h2>Profil PPID BPMP NTB</h2><p>PPID BPMP NTB hadir untuk memastikan keterbukaan informasi publik berjalan cepat, tepat, dan akuntabel bagi masyarakat.</p>',
                'template' => 'profile',
                'is_highlighted' => true,
            ],
            'profil-pejabat' => [
                'title' => 'Profil Pejabat',
                'summary' => 'Profil pejabat pengelola informasi dan dokumentasi.',
                'content_html' => '<h2>Profil Pejabat</h2><p>Pejabat PPID BPMP NTB bertanggung jawab menjaga kualitas layanan informasi dan dokumentasi secara profesional.</p>',
                'template' => 'profile',
            ],
            'profil-sdm' => [
                'title' => 'Profil SDM',
                'summary' => 'Informasi singkat tentang sumber daya manusia PPID.',
                'content_html' => '<h2>Profil SDM</h2><p>Tim PPID didukung SDM yang adaptif, kolaboratif, dan berorientasi pada layanan publik.</p>',
                'template' => 'profile',
            ],
            'jenis-informasi' => [
                'title' => 'Jenis Informasi',
                'summary' => 'Klasifikasi informasi publik yang tersedia.',
                'content_html' => '<h2>Jenis Informasi</h2><p>Portal ini menyediakan informasi berkala, serta-merta, setiap saat, dan informasi yang dikecualikan sesuai peraturan.</p>',
            ],
            'standar-pelayanan' => [
                'title' => 'Standar Pelayanan',
                'summary' => 'Standar layanan informasi publik BPMP NTB.',
                'content_html' => '<h2>Standar Pelayanan</h2><p>Standar pelayanan disusun untuk menjamin proses layanan yang efisien, terukur, dan mudah diakses publik.</p>',
            ],
            'regulasi' => [
                'title' => 'Regulasi',
                'summary' => 'Kumpulan regulasi dan dasar hukum keterbukaan informasi.',
                'content_html' => '<h2>Regulasi</h2><p>Regulasi PPID menjadi dasar pelaksanaan layanan informasi dan tata kelola dokumen resmi.</p>',
            ],
            'pos' => [
                'title' => 'POS',
                'summary' => 'Prosedur operasional standar layanan PPID.',
                'content_html' => '<h2>POS Pelayanan</h2><p>POS memandu proses layanan informasi publik dari penerimaan, verifikasi, hingga penyelesaian permohonan.</p>',
            ],
            'laporan' => [
                'title' => 'Laporan',
                'summary' => 'Laporan layanan PPID dan keterbukaan informasi.',
                'content_html' => '<h2>Laporan</h2><p>Laporan ini berisi statistik layanan, capaian, dan evaluasi penyelenggaraan keterbukaan informasi publik.</p>',
            ],
        ];

        $pageModels = collect($pages)->mapWithKeys(function (array $page, string $slug) use ($superAdmin) {
            return [$slug => Page::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $page['title'],
                    'slug' => $slug,
                    'summary' => $page['summary'],
                    'content_html' => $page['content_html'],
                    'content_json' => [],
                    'template' => $page['template'] ?? 'default',
                    'author_id' => $superAdmin->getKey(),
                    'status' => PublicationStatus::Published->value,
                    'published_at' => now(),
                    'meta_title' => $page['title'].' | PPID BPMP NTB',
                    'meta_description' => $page['summary'],
                    'hero_payload' => [],
                    'is_highlighted' => (bool) ($page['is_highlighted'] ?? false),
                ]
            )];
        });

        Post::query()->updateOrCreate(
            ['slug' => 'peluncuran-portal-ppid-bpmp-ntb'],
            [
                'title' => 'Peluncuran Portal PPID BPMP NTB',
                'excerpt' => 'Portal baru PPID BPMP NTB resmi diluncurkan untuk memperkuat keterbukaan informasi publik yang modern dan terintegrasi.',
                'content_html' => '<h2>Portal Resmi Diluncurkan</h2><p>PPID BPMP NTB menghadirkan portal informasi publik yang lebih modern, responsif, dan mudah diakses masyarakat.</p><p>Portal ini dirancang untuk mempermudah pencarian informasi, dokumen, dan publikasi terbaru.</p>',
                'content_json' => [],
                'category_id' => $categories['informasi-publik']->id,
                'author_id' => $superAdmin->id,
                'status' => PublicationStatus::Published->value,
                'published_at' => now()->subDays(4),
                'meta_title' => 'Peluncuran Portal PPID BPMP NTB',
                'meta_description' => 'Portal informasi publik BPMP NTB resmi diluncurkan.',
                'tags' => ['portal', 'ppid', 'informasi publik'],
                'is_featured' => true,
                'reading_time' => 2,
            ]
        );

        Post::query()->updateOrCreate(
            ['slug' => 'penguatan-layanan-dokumen-digital'],
            [
                'title' => 'Penguatan Layanan Dokumen Digital',
                'excerpt' => 'BPMP NTB memperluas akses dokumen digital untuk mendukung pelayanan publik yang efisien.',
                'content_html' => '<h2>Dokumen Digital</h2><p>Layanan dokumen digital memudahkan masyarakat memperoleh bahan informasi yang diperlukan dengan cepat.</p>',
                'content_json' => [],
                'category_id' => $categories['informasi-publik']->id,
                'author_id' => $editor->id,
                'status' => PublicationStatus::Published->value,
                'published_at' => now()->subDays(2),
                'meta_title' => 'Penguatan Layanan Dokumen Digital',
                'meta_description' => 'Layanan dokumen digital PPID BPMP NTB semakin diperkuat.',
                'tags' => ['dokumen', 'digital'],
                'reading_time' => 1,
            ]
        );

        Document::query()->updateOrCreate(
            ['slug' => 'laporan-layanan-ppid-2025'],
            [
                'title' => 'Laporan Layanan PPID 2025',
                'summary' => 'Ringkasan statistik layanan informasi publik sepanjang tahun 2025.',
                'category_id' => $categories['laporan']->id,
                'author_id' => $superAdmin->id,
                'file_id' => null,
                'status' => PublicationStatus::Published->value,
                'published_at' => now()->subDay(),
                'meta_title' => 'Laporan Layanan PPID 2025',
                'meta_description' => 'Laporan layanan PPID BPMP NTB tahun 2025.',
            ]
        );

        Document::query()->updateOrCreate(
            ['slug' => 'regulasi-keterbukaan-informasi'],
            [
                'title' => 'Regulasi Keterbukaan Informasi',
                'summary' => 'Kumpulan referensi dasar hukum layanan informasi publik.',
                'category_id' => $categories['regulasi']->id,
                'author_id' => $editor->id,
                'file_id' => null,
                'status' => PublicationStatus::Published->value,
                'published_at' => now()->subDays(3),
                'meta_title' => 'Regulasi Keterbukaan Informasi',
                'meta_description' => 'Dokumen regulasi PPID BPMP NTB.',
            ]
        );

        $profilMenu = Menu::query()->updateOrCreate(
            ['slug' => 'profil'],
            [
                'title' => 'Profil',
                'type' => MenuType::Internal->value,
                'url' => '/profil',
                'target' => MenuTarget::SameTab->value,
                'location' => 'primary',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $primaryMenus = [
            ['title' => 'Beranda', 'slug' => 'beranda', 'url' => '/', 'sort_order' => 1],
            ['title' => 'Jenis Informasi', 'slug' => 'jenis-informasi', 'url' => '/halaman/jenis-informasi', 'sort_order' => 3, 'page_id' => $pageModels['jenis-informasi']->id],
            ['title' => 'Standar Pelayanan', 'slug' => 'standar-pelayanan', 'url' => '/halaman/standar-pelayanan', 'sort_order' => 4, 'page_id' => $pageModels['standar-pelayanan']->id],
            ['title' => 'Regulasi', 'slug' => 'regulasi', 'url' => '/halaman/regulasi', 'sort_order' => 5, 'page_id' => $pageModels['regulasi']->id],
            ['title' => 'POS', 'slug' => 'pos', 'url' => '/halaman/pos', 'sort_order' => 6, 'page_id' => $pageModels['pos']->id],
            ['title' => 'Laporan', 'slug' => 'laporan', 'url' => '/halaman/laporan', 'sort_order' => 7, 'page_id' => $pageModels['laporan']->id],
            ['title' => 'Satu Data', 'slug' => 'satu-data', 'type' => MenuType::External->value, 'url' => 'https://data.kemendikdasmen.go.id/', 'target' => MenuTarget::NewTab->value, 'sort_order' => 8],
        ];

        foreach ($primaryMenus as $menu) {
            Menu::query()->updateOrCreate(
                ['slug' => $menu['slug'], 'location' => 'primary'],
                array_merge([
                    'type' => MenuType::Internal->value,
                    'target' => MenuTarget::SameTab->value,
                    'location' => 'primary',
                    'is_active' => true,
                ], $menu)
            );
        }

        collect([
            ['title' => 'Profil PPID', 'slug' => 'profil-ppid', 'page_id' => $pageModels['profil-ppid']->id, 'sort_order' => 1],
            ['title' => 'Profil Pejabat', 'slug' => 'profil-pejabat', 'page_id' => $pageModels['profil-pejabat']->id, 'sort_order' => 2],
            ['title' => 'Profil SDM', 'slug' => 'profil-sdm', 'page_id' => $pageModels['profil-sdm']->id, 'sort_order' => 3],
        ])->each(function (array $item) use ($profilMenu) {
            Menu::query()->updateOrCreate(
                ['slug' => $item['slug'], 'location' => 'primary'],
                [
                    'title' => $item['title'],
                    'slug' => $item['slug'],
                    'type' => MenuType::Internal->value,
                    'url' => '/halaman/'.$item['slug'],
                    'target' => MenuTarget::SameTab->value,
                    'location' => 'primary',
                    'parent_id' => $profilMenu->id,
                    'page_id' => $item['page_id'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ]
            );
        });

        collect([
            ['title' => 'Tentang PPID', 'slug' => 'tentang-ppid', 'url' => '/halaman/profil-ppid', 'location' => 'footer', 'sort_order' => 1],
            ['title' => 'Dokumen Publik', 'slug' => 'dokumen-publik', 'url' => '/dokumen', 'location' => 'footer', 'sort_order' => 2],
            ['title' => 'Kontak', 'slug' => 'kontak', 'url' => '/#footer', 'location' => 'quick-links', 'sort_order' => 1],
            ['title' => 'Berita', 'slug' => 'berita', 'url' => '/berita', 'location' => 'quick-links', 'sort_order' => 2],
        ])->each(function (array $menu) {
            Menu::query()->updateOrCreate(
                ['slug' => $menu['slug'], 'location' => $menu['location']],
                [
                    'title' => $menu['title'],
                    'slug' => $menu['slug'],
                    'type' => MenuType::Internal->value,
                    'url' => $menu['url'],
                    'target' => MenuTarget::SameTab->value,
                    'location' => $menu['location'],
                    'sort_order' => $menu['sort_order'],
                    'is_active' => true,
                ]
            );
        });
    }
}
