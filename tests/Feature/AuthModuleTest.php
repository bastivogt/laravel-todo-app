<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_can_view_auth_forms_and_are_redirected_from_protected_pages(): void
    {
        $this->get('/auth/login')->assertOk()->assertSee('Login')
            ->assertSee('href="'.route('auth.show.login.form').'"', false);
        $this->get('/auth/register')->assertOk()->assertSee('Register');
        $this->get('/auth/edit-profile')->assertRedirect(route('auth.show.login.form'));
        $this->get('/todos')->assertRedirect(route('auth.show.login.form'));
    }

    public function test_registration_validates_input_and_logs_the_user_in(): void
    {
        $this->post('/auth/register', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'password',
            'password_confirmation' => 'wrong',
        ])->assertSessionHasErrors('password');
        $this->assertGuest();

        $this->post('/auth/register', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('/todos');

        $user = User::where('email', 'alice@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('password', $user->password));
        $this->get('/todos')->assertOk();
        $this->post('/todos', ['title' => 'First todo'])->assertRedirect('/todos');
        $this->assertDatabaseHas('todos', ['user_id' => $user->id, 'title' => 'First todo']);
        $this->get('/todos')->assertOk()->assertSee('First todo');
    }

    public function test_login_and_logout_keep_existing_routes_working(): void
    {
        $user = User::factory()->create();

        $this->from('/auth/login')->post('/auth/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertRedirect('/auth/login')->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/todos');
        $this->assertAuthenticatedAs($user);

        $this->post('/auth/logout')->assertRedirect(route('auth.show.login.form'));
        $this->assertGuest();
    }

    public function test_profile_and_password_can_be_updated(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user);

        $this->get('/auth/edit-profile')->assertOk()->assertSee('Back to Todos');
        $this->get('/auth/edit-password')->assertOk();
        $this->put('/auth/update-profile', [
            'name' => 'Alice',
            'email' => $other->email,
        ])->assertSessionHasErrors('email');

        $this->put('/auth/update-profile', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Alice', 'email' => 'alice@example.com']);

        $this->put('/auth/update-password', [
            'current_password' => 'wrong',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));

        $this->put('/auth/update-password', [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_module_can_use_its_own_layout_and_project_independent_destinations(): void
    {
        config([
            'auth-module.layout' => 'auth-module::layout',
            'auth-module.redirect_after_auth' => '/dashboard',
            'auth-module.home_url' => '/dashboard',
            'auth-module.home_label' => 'Back to dashboard',
        ]);

        $this->get('/auth/login')->assertOk()->assertDontSee('Todo App');
        $this->get('/auth/register')->assertOk()->assertDontSee('Todo App');
        $this->post('/auth/register', [
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('/dashboard');
        $this->get('/auth/edit-profile')->assertOk()->assertSee('/dashboard')->assertSee('Back to dashboard');
        $this->get('/auth/edit-password')->assertOk()->assertSee('/dashboard')->assertSee('Back to dashboard');
    }
}
