<?php

namespace Tests\Feature;

use App\Models\Petugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_index_requires_authentication(): void
    {
        $response = $this->get(route('petugas.index'));
        $response->assertRedirect('/login');
    }

    public function test_can_list_petugas(): void
    {
        Petugas::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('petugas.index'));
        $response->assertStatus(200);
    }

    public function test_can_create_petugas(): void
    {
        $response = $this->actingAs($this->admin)->post(route('petugas.store'), [
            'nama' => 'Ustadz Ahmad',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('petugas', ['nama' => 'Ustadz Ahmad']);
    }

    public function test_can_update_petugas(): void
    {
        $petugas = Petugas::factory()->create(['nama' => 'Old Name']);

        $response = $this->actingAs($this->admin)->put(route('petugas.update', $petugas), [
            'nama' => 'Updated Name',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('petugas', ['nama' => 'Updated Name']);
        $this->assertDatabaseMissing('petugas', ['nama' => 'Old Name']);
    }

    public function test_can_delete_petugas(): void
    {
        $petugas = Petugas::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('petugas.destroy', $petugas));

        $response->assertRedirect();
        $this->assertDatabaseMissing('petugas', ['id' => $petugas->id]);
    }

    public function test_validation_requires_nama(): void
    {
        $response = $this->actingAs($this->admin)->post(route('petugas.store'), [
            'nama' => '',
        ]);

        $response->assertSessionHasErrors(['nama']);
    }
}
