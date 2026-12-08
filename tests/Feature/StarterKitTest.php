<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StarterKitTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User { return User::factory()->create(['role' => 'admin']); }
    private function user(): User { return User::factory()->create(['role' => 'user']); }

    public function test_login_redirects_by_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'secret-pass']);
        $this->post('/login', ['email' => $admin->email, 'password' => 'secret-pass'])->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');
        $user = User::factory()->create(['password' => 'secret-pass']);
        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass'])->assertRedirect(route('dashboard'));
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = $this->user();
        $this->post('/login', ['email' => $user->email, 'password' => 'nope'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_register_creates_user_role_only(): void
    {
        $this->post('/register', ['name' => 'A', 'email' => 'a@x.test', 'password' => 'password1', 'password_confirmation' => 'password1', 'role' => 'admin'])
            ->assertRedirect(route('dashboard'));
        $this->assertSame('user', User::firstWhere('email', 'a@x.test')->role);
    }

    public function test_roles_are_enforced_on_server(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs($this->user())->get('/admin')->assertForbidden();
        $this->actingAs($this->user())->get('/admin/users')->assertForbidden();
        $this->actingAs($this->admin())->get('/dashboard')->assertForbidden();
        $this->actingAs($this->admin())->get('/admin')->assertOk();
    }

    public function test_admin_user_crud_and_validation(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->post('/admin/users', ['name' => '', 'email' => 'bad', 'role' => 'root'])->assertSessionHasErrors(['name', 'email', 'role', 'password']);
        $this->post('/admin/users', ['name' => 'B', 'email' => 'b@x.test', 'role' => 'user', 'password' => 'password1'])->assertRedirect('/admin/users');
        $b = User::firstWhere('email', 'b@x.test');
        $this->put("/admin/users/{$b->id}", ['name' => 'B2', 'email' => 'b@x.test', 'role' => 'admin'])->assertRedirect();
        $this->assertSame('admin', $b->fresh()->role);
        $this->delete("/admin/users/{$b->id}")->assertRedirect();
        $this->assertModelMissing($b);
        $this->delete("/admin/users/{$admin->id}")->assertStatus(422);
    }
}
