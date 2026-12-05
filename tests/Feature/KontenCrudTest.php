<?php

namespace Tests\Feature;

use App\Models\Konten;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KontenCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_konten_tengah_index_requires_authentication(): void
    {
        $this->get(route('konten-tengah.index'))->assertRedirect('/login');
    }

    public function test_can_list_konten_tengah(): void
    {
        Konten::factory()->count(3)->create(['posisi' => '1']);
        $response = $this->actingAs($this->admin)->get(route('konten-tengah.index'));
        $response->assertStatus(200);
    }

    public function test_can_create_konten_tengah(): void
    {
        $response = $this->actingAs($this->admin)->post(route('konten-tengah.store'), [
            'posisi' => '1',
            'teks' => 'Konten tengah',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('konten', ['teks' => 'Konten tengah', 'posisi' => '1']);
    }

    public function test_can_create_konten_tengah_with_quoted_by(): void
    {
        $response = $this->actingAs($this->admin)->post(route('konten-tengah.store'), [
            'posisi' => '1',
            'teks' => 'Teks hadits',
            'quoted_by' => 'HR. Bukhari',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('konten', [
            'teks' => 'Teks hadits',
            'quoted_by' => 'HR. Bukhari',
            'posisi' => '1',
        ]);
    }

    public function test_create_konten_tengah_requires_content(): void
    {
        $response = $this->actingAs($this->admin)->post(route('konten-tengah.store'), [
            'posisi' => '1',
            'arab' => '',
            'teks' => '',
        ]);
        $response->assertSessionHasErrors(['arab']);
    }

    public function test_create_konten_tengah_allows_arab_only(): void
    {
        $response = $this->actingAs($this->admin)->post(route('konten-tengah.store'), [
            'posisi' => '1',
            'arab' => 'بسم الله',
            'teks' => '',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('konten', ['arab' => 'بسم الله', 'posisi' => '1']);
    }

    public function test_can_update_konten_tengah(): void
    {
        $konten = Konten::factory()->create(['posisi' => '1', 'teks' => 'Old text']);
        $response = $this->actingAs($this->admin)->put(route('konten-tengah.update', $konten), [
            'posisi' => '1',
            'teks' => 'Updated text',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('konten', ['teks' => 'Updated text', 'posisi' => '1']);
    }

    public function test_can_soft_delete_konten_tengah(): void
    {
        $konten = Konten::factory()->create(['posisi' => '1']);
        $this->actingAs($this->admin)->delete(route('konten-tengah.destroy', $konten));
        $this->assertSoftDeleted($konten);
    }

    public function test_can_toggle_status_konten_tengah(): void
    {
        $konten = Konten::factory()->create(['posisi' => '1', 'status' => '0']);
        $this->actingAs($this->admin)->post(route('konten-tengah.status', $konten));
        $this->assertDatabaseHas('konten', ['id' => $konten->id, 'status' => '1']);
    }

    // --- Running Text ---

    public function test_running_text_index_requires_authentication(): void
    {
        $this->get(route('running-text.index'))->assertRedirect('/login');
    }

    public function test_can_list_running_text(): void
    {
        Konten::factory()->count(3)->create(['posisi' => '2']);
        $response = $this->actingAs($this->admin)->get(route('running-text.index'));
        $response->assertStatus(200);
    }

    public function test_can_create_running_text(): void
    {
        $response = $this->actingAs($this->admin)->post(route('running-text.store'), [
            'posisi' => '2',
            'teks' => 'Running text',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('konten', ['teks' => 'Running text', 'posisi' => '2']);
    }

    public function test_create_running_text_requires_teks(): void
    {
        $response = $this->actingAs($this->admin)->post(route('running-text.store'), [
            'posisi' => '2',
            'teks' => '',
        ]);
        $response->assertSessionHasErrors(['teks']);
    }

    public function test_rejects_invalid_posisi(): void
    {
        $response = $this->actingAs($this->admin)->post(route('running-text.store'), [
            'posisi' => '99',
            'teks' => 'Teks',
        ]);
        $response->assertSessionHasErrors(['posisi']);
    }

    public function test_can_update_running_text(): void
    {
        $konten = Konten::factory()->create(['posisi' => '2', 'teks' => 'Old text']);
        $response = $this->actingAs($this->admin)->put(route('running-text.update', $konten), [
            'posisi' => '2',
            'teks' => 'Updated text',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('konten', ['teks' => 'Updated text', 'posisi' => '2']);
    }

    public function test_can_soft_delete_running_text(): void
    {
        $konten = Konten::factory()->create(['posisi' => '2']);
        $this->actingAs($this->admin)->delete(route('running-text.destroy', $konten));
        $this->assertSoftDeleted($konten);
    }

    public function test_can_toggle_status_running_text(): void
    {
        $konten = Konten::factory()->create(['posisi' => '2', 'status' => '0']);
        $this->actingAs($this->admin)->post(route('running-text.status', $konten));
        $this->assertDatabaseHas('konten', ['id' => $konten->id, 'status' => '1']);
    }
}
