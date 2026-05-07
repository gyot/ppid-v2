<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_navigation_endpoint_returns_primary_menu_items(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->getJson('/api/v1/public/navigation');

        $response
            ->assertOk()
            ->assertJsonPath('primary.0.title', 'Beranda')
            ->assertJsonPath('primary.1.title', 'Profil');
    }
}
