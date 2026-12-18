<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'phone_full' => '+2290190000000',
            'whatsapp_full' => '+2290190000000',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('articles.index', absolute: false));
    }

    public function test_benin_numbers_with_01_prefix_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Benin User',
            'email' => 'benin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'phone_full' => '+2290172123456',
            'whatsapp_full' => '+2290173123456',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('articles.index', absolute: false));
        $this->assertDatabaseHas('users', ['email' => 'benin@example.com', 'telephone' => '+2290172123456']);
    }

    public function test_registration_page_applies_benin_numbering_plan(): void
    {
        // La règle Bénin côté navigateur : 10 chiffres commençant par 01.
        $this->get('/register')
            ->assertOk()
            ->assertSee('/^01\d{8}$/', false);
    }
}
