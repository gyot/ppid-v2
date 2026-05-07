<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['group' => 'identity', 'key' => 'site_name', 'label' => 'Nama Situs', 'type' => 'text', 'value' => 'Portal Resmi PPID BPMP NTB', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'identity', 'key' => 'tagline', 'label' => 'Tagline', 'type' => 'text', 'value' => 'Transparansi informasi publik yang cepat, akurat, dan akuntabel.', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'contact', 'key' => 'office_address', 'label' => 'Alamat Kantor', 'type' => 'textarea', 'value' => 'Jl. Panji Tilar Negara No. 8, Mataram, Nusa Tenggara Barat', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'contact', 'key' => 'office_email', 'label' => 'Email', 'type' => 'text', 'value' => 'ppid@bpmpntb.go.id', 'is_public' => true, 'sort_order' => 2],
            ['group' => 'contact', 'key' => 'office_phone', 'label' => 'Telepon', 'type' => 'text', 'value' => '(0370) 000000', 'is_public' => true, 'sort_order' => 3],
            ['group' => 'social', 'key' => 'social_links', 'label' => 'Sosial Media', 'type' => 'json', 'value' => [
                ['name' => 'Instagram', 'url' => 'https://instagram.com'],
                ['name' => 'YouTube', 'url' => 'https://youtube.com'],
                ['name' => 'Facebook', 'url' => 'https://facebook.com'],
            ], 'is_public' => true, 'sort_order' => 1],
            ['group' => 'seo', 'key' => 'default_meta_title', 'label' => 'Meta Title Default', 'type' => 'text', 'value' => 'Portal Resmi PPID BPMP NTB', 'is_public' => true, 'sort_order' => 1],
            ['group' => 'seo', 'key' => 'default_meta_description', 'label' => 'Meta Description Default', 'type' => 'textarea', 'value' => 'Portal informasi publik BPMP NTB dengan layanan dokumen, berita, regulasi, dan profil kelembagaan.', 'is_public' => true, 'sort_order' => 2],
        ];

        foreach ($settings as $setting) {
            Setting::query()->updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
