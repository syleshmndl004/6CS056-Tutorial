<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_only_see_their_own_tasks_in_the_list(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownTask = $owner->tasks()->create($this->taskData('My private task'));
        $otherUser->tasks()->create($this->taskData('Another user task'));

        $this->actingAs($owner)
            ->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('My private task')
            ->assertDontSeeText('Another user task');

        $this->assertDatabaseHas('tasks', [
            'id' => $ownTask->id,
            'user_id' => $owner->id,
        ]);
    }

    public function test_users_can_create_tasks_only_for_themselves(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($owner)
            ->post(route('tasks.store'), [
                ...$this->taskData('Owned task'),
                'user_id' => $otherUser->id,
            ])
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Owned task',
            'user_id' => $owner->id,
        ]);
    }

    public function test_non_owners_cannot_view_edit_update_or_delete_a_task(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = $owner->tasks()->create($this->taskData('Owner task'));

        $this->actingAs($otherUser)
            ->get(route('tasks.show', $task))
            ->assertForbidden();

        $this->get(route('tasks.edit', $task))
            ->assertForbidden();

        $this->put(route('tasks.update', $task), $this->taskData('Tampered task'))
            ->assertForbidden();

        $this->delete(route('tasks.destroy', $task))
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Owner task',
            'user_id' => $owner->id,
        ]);
    }

    public function test_admins_can_see_and_manage_tasks_from_all_users(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $owner = User::factory()->create();
        $task = $owner->tasks()->create($this->taskData('User task'));

        $this->actingAs($admin)
            ->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('User task');

        $this->get(route('tasks.edit', $task))
            ->assertOk();

        $this->put(route('tasks.update', $task), $this->taskData('Admin updated task'))
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Admin updated task',
            'user_id' => $owner->id,
        ]);
    }

    public function test_regular_users_are_not_authorized_for_the_admin_gate(): void
    {
        $user = User::factory()->create();

        $this->assertFalse($user->can('access-admin'));
    }

    /**
     * @return array{title: string, description: string, status: string, due_date: string}
     */
    private function taskData(string $title): array
    {
        return [
            'title' => $title,
            'description' => 'Task description',
            'status' => 'pending',
            'due_date' => '2026-12-10',
        ];
    }
}
