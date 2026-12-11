<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_api_requires_a_bearer_token(): void
    {
        $this->getJson('/api/tasks')
            ->assertUnauthorized();
    }

    public function test_user_can_get_a_token_and_access_their_tasks(): void
    {
        $user = User::factory()->create([
            'email' => 'api-user@example.com',
            'password' => 'correct-password',
        ]);
        $user->tasks()->create([
            'title' => 'Private API task',
            'description' => null,
            'status' => 'pending',
            'due_date' => null,
        ]);

        $tokenResponse = $this->postJson('/api/login', [
            'email' => 'api-user@example.com',
            'password' => 'correct-password',
        ]);

        $tokenResponse
            ->assertOk()
            ->assertJsonPath('token_type', 'Bearer');

        $token = $tokenResponse->json('token');

        $this->withToken($token)
            ->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Private API task');
    }

    public function test_api_task_creation_uses_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $otherUser = User::factory()->create();

        $this->withToken($token)
            ->postJson('/api/tasks', [
                'title' => 'API-created task',
                'description' => 'Created over the API',
                'status' => 'pending',
                'due_date' => null,
                'user_id' => $otherUser->id,
            ])
            ->assertCreated()
            ->assertJsonPath('data.title', 'API-created task');

        $this->assertDatabaseHas('tasks', [
            'title' => 'API-created task',
            'user_id' => $user->id,
        ]);
    }

    public function test_api_users_cannot_access_another_users_task(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $owner = User::factory()->create();
        $task = $owner->tasks()->create([
            'title' => 'Protected task',
            'description' => null,
            'status' => 'pending',
            'due_date' => null,
        ]);

        $this->withToken($token)
            ->getJson('/api/tasks/'.$task->id)
            ->assertForbidden();
    }

    public function test_api_logout_revokes_the_current_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertNoContent();

        $this->assertDatabaseCount('personal_access_tokens', 0);

        Auth::forgetGuards();

        $this->withToken($token)
            ->getJson('/api/tasks')
            ->assertUnauthorized();
    }
}
