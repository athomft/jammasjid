<?php

namespace Tests\Feature;

use App\Livewire\Background;
use App\Models\Background as BackgroundModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BackgroundTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_access_background_picture_page(): void
    {
        $user = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($user)->get(route('pengaturan.background', 'picture'));

        $response->assertStatus(200);
        $response->assertSee('Pictures');
        $response->assertSee(route('pengaturan.background', 'video'));
    }

    public function test_can_access_background_video_page(): void
    {
        $user = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($user)->get(route('pengaturan.background', 'video'));

        $response->assertStatus(200);
        $response->assertSee('Videos');
        $response->assertSee(route('pengaturan.background', 'picture'));
    }

    public function test_livewire_background_set_tipe_redirects_to_route(): void
    {
        $user = User::factory()->create(['is_admin' => true]);

        Livewire::actingAs($user)
            ->test(Background::class, ['tipe' => 'picture'])
            ->call('setTipe', 'video')
            ->assertRedirect(route('pengaturan.background', 'video'));
    }

    public function test_livewire_background_actions_redirect_to_background_route(): void
    {
        $user = User::factory()->create(['is_admin' => true]);
        $bg = BackgroundModel::create([
            'tipe' => 'picture',
            'file' => 'test.jpg',
            'status' => '1',
        ]);

        Livewire::actingAs($user)
            ->test(Background::class, ['tipe' => 'picture'])
            ->call('toggleStatus', $bg->id)
            ->assertRedirect(route('pengaturan.background', 'picture'));

        Livewire::actingAs($user)
            ->test(Background::class, ['tipe' => 'picture'])
            ->call('deactivateAll')
            ->assertRedirect(route('pengaturan.background', 'picture'));

        Livewire::actingAs($user)
            ->test(Background::class, ['tipe' => 'picture'])
            ->call('activateAll')
            ->assertRedirect(route('pengaturan.background', 'picture'));
    }
}
