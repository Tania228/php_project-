<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Tasks;  
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'pending',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'title' => 'Test Task',
                'status' => 'pending'
            ]);
    }

    public function test_user_can_view_own_tasks(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        // Используем Tasks::factory()
        Tasks::factory()->create([
            'user_id' => $user->id,
            'title' => 'My Task'
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }

    public function test_user_cannot_view_others_task(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        // Используем Tasks::factory()
        $task = Tasks::factory()->create([
            'user_id' => $user2->id,
        ]);

        $token = $user1->createToken('test')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks/' . $task->id);

        $response->assertStatus(403);
    }
}
