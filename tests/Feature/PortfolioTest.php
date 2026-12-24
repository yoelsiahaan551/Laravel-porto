<?php

namespace Tests\Feature;

use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_landing_page_renders_real_github_and_roblox_projects(): void
    {
        $this->seed(ProjectSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Yoel Siahaan');
        $response->assertSee('Setan Panjang: Begu Ganjang');
        $response->assertSee('Bersantai Sejenak');
        $response->assertSee('BradkeryWeb');
        $response->assertSee('Pengaduan Masyarakat');
        $response->assertSee('SmartSchool &amp; Perpustakaan', false);
        $response->assertDontSee('TicketWave');
    }

    public function test_project_detail_endpoint_returns_json(): void
    {
        $this->seed(ProjectSeeder::class);

        $response = $this->getJson('/api/projects/setan-panjang-begu-ganjang');

        $response->assertOk()
            ->assertJsonPath('project.slug', 'setan-panjang-begu-ganjang')
            ->assertJsonPath('project.category', 'roblox');
    }

    public function test_inquiry_can_be_submitted_and_persisted(): void
    {
        $response = $this->postJson('/inquiries', [
            'name' => 'Raka Dev',
            'email' => 'raka@example.com',
            'discord_handle' => '@rakadev',
            'service_type' => 'hybrid_ecosystem',
            'budget_range' => 'Rp 8jt – 20jt',
            'timeline' => '2 – 4 Minggu',
            'message' => 'Ingin membuat map Roblox bertema horor lokal sekaligus web portal Laravel.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('inquiries', [
            'email' => 'raka@example.com',
            'service_type' => 'hybrid_ecosystem',
        ]);
    }

    public function test_inquiry_validation_rejects_incomplete_payload(): void
    {
        $response = $this->postJson('/inquiries', [
            'name' => '',
            'email' => 'not-an-email',
            'service_type' => 'invalid',
            'message' => 'short',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'service_type', 'budget_range', 'message']);
    }
}
