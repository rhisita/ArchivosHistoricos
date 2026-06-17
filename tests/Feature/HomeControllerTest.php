<?php

namespace Tests\Feature;

use Tests\TestCase;
use SisArchivos\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function testHomeRequiresAuthentication()
    {
        $response = $this->get('/home');

        $response->assertRedirect('/login');
    }

    public function testAuthenticatedUserCanAccessHome()
    {
        $user = factory(User::class)->create();

        $response = $this->actingAs($user)->get('/home');

        $response->assertStatus(200);
        $response->assertViewIs('index');
    }

    public function testWelcomePageIsAccessible()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function testLoginPageIsAccessible()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function testRegisterPageIsAccessible()
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function testUserCanRegister()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/home');
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
        ]);
    }

    public function testUserCanLogin()
    {
        $user = factory(User::class)->create([
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);
    }

    public function testLoginFailsWithWrongPassword()
    {
        $user = factory(User::class)->create([
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function testUserCanLogout()
    {
        $user = factory(User::class)->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }
}
