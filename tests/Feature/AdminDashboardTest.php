<?php

namespace Tests\Feature;

use App\Models\Masjid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect('/login');
    }

    public function test_dashboard_loads_without_masjid(): void
    {
        $this->actingAs($this->admin)->get(route('dashboard'))->assertStatus(200);
    }

    public function test_dashboard_loads_with_masjid(): void
    {
        Masjid::factory()->create();
        $this->actingAs($this->admin)->get(route('dashboard'))->assertStatus(200);
    }
}
