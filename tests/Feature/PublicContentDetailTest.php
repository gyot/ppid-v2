<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_detail_endpoint_returns_seeded_page(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->getJson('/api/v1/public/pages/jenis-informasi');

        $response
            ->assertOk()
            ->assertJsonPath('data.slug', 'jenis-informasi')
            ->assertJsonPath('data.title', 'Jenis Informasi');
    }

    public function test_public_post_detail_endpoint_returns_seeded_post(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->getJson('/api/v1/public/posts/penguatan-layanan-dokumen-digital');

        $response
            ->assertOk()
            ->assertJsonPath('data.slug', 'penguatan-layanan-dokumen-digital')
            ->assertJsonPath('data.title', 'Penguatan Layanan Dokumen Digital');
    }
}
