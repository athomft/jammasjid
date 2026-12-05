<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['uid' => 'mainadmin']);
    }

    public function test_index_requires_authentication(): void
    {
        $this->get(route('users.index'))->assertRedirect('/login');
    }

    public function test_can_list_users(): void
    {
        User::factory()->count(3)->create();
        $response = $this->actingAs($this->admin)->get(route('users.index'));
        $response->assertStatus(200);
    }

    public function test_can_create_user(): void
    {
        $response = $this->actingAs($this->admin)->post(route('users.store'), [
            'uid' => 'newuser',
            'nama' => 'New User',
            'password' => 'secret123',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['uid' => 'newuser']);
    }

    public function test_create_validates_unique_uid(): void
    {
        $response = $this->actingAs($this->admin)->post(route('users.store'), [
            'uid' => 'mainadmin',
            'nama' => 'Duplicate',
        ]);
        $response->assertSessionHasErrors(['uid']);
    }

    public function test_can_update_user(): void
    {
        $user = User::factory()->create(['uid' => 'updateuser']);
        $response = $this->actingAs($this->admin)->put(route('users.update', $user), [
            'uid' => 'updateduser',
            'nama' => 'Updated Name',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['uid' => 'updateduser', 'nama' => 'Updated Name']);
    }

    public function test_update_validates_unique_uid_except_self(): void
    {
        $response = $this->actingAs($this->admin)->put(route('users.update', $this->admin), [
            'uid' => 'mainadmin',
            'nama' => 'Still Admin',
        ]);
        $response->assertRedirect();
    }

    public function test_can_delete_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($this->admin)->delete(route('users.destroy', $user));
        $this->assertSoftDeleted($user);
    }
}
