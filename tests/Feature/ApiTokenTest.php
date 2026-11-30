<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ApiTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_token_is_issued_hashed_and_revocable(): void
    {
        $user = User::query()->create([
            'name' => 'Buyer', 'email' => 'buyer@example.test', 'password' => 'test-pass',
        ]);

        $this->postJson('/api/v1/bookings')->assertUnauthorized();
        $issued = $this->postJson('/api/v1/tokens', [
            'email' => $user->email, 'password' => 'test-pass', 'device_name' => 'phone',
        ])->assertCreated()->assertJsonPath('token_type', 'Bearer');

        [$id, $plain] = explode('|', $issued->json('access_token'), 2);
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $id, 'token' => hash('sha256', $plain)]);

        $headers = ['Authorization' => 'Bearer '.$issued->json('access_token')];
        Auth::forgetGuards();
        $this->deleteJson('/api/v1/tokens/current', [], $headers)->assertNoContent();
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $id]);

        Auth::forgetGuards();
        $this->postJson('/api/v1/bookings', [], $headers)->assertUnauthorized();
    }
}
