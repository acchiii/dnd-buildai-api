<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_creates_a_client_account(): void
    {
        $response = $this->postJson('/api/register', [
            'first_name' => 'Archie',
            'last_name' => 'Belarmino',
            'email' => 'archie@example.com',
            'password' => 'admin123',
            'password_confirmation' => 'admin123',
            'contact_number' => '09938104585',
            'role' => 'client',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('user.first_name', 'Archie')
            ->assertJsonPath('user.last_name', 'Belarmino')
            ->assertJsonPath('user.role', 'client');

        $this->assertDatabaseHas('users', [
            'email' => 'archie@example.com',
            'role' => 'client',
        ]);
    }

    public function test_public_registration_rejects_admin_role(): void
    {
        $response = $this->postJson('/api/register', [
            'first_name' => 'Archie',
            'last_name' => 'Belarmino',
            'email' => 'archie@example.com',
            'password' => 'admin123',
            'password_confirmation' => 'admin123',
            'contact_number' => '09938104585',
            'role' => 'admin',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('role');

        $this->assertDatabaseCount('users', 0);
    }
}
