// File: tests/Http/Controllers/ApiTest.php

namespace Tests\Http\Controllers\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class ApiControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker, WithoutMiddleware;

    public function test_store_valid_data()
    {
        $response = $this->post(route('api.store'), [
            'name' => 'Test Task',
            'description' => 'This is a test task',
        ]);

        $response->assertStatus(201);
        $response->assertJson(['message' => 'Task created successfully']);

        // Verify task was created
        $this->assertEquals('Test Task', $this->app['task')->latest()->first()['name']);
    }

    public function test_store_invalid_data()
    {
        $response = $this->post(route('api.store'), [
            'name' => '',
            'description' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJson(['message' => 'The given data was invalid.']);
    }

    public function test_store_duplicate_task()
    {
        $task = factory(Task::class)->create();

        $response = $this->post(route('api.store'), [
            'name' => $task->name,
            'description' => $task->description,
        ]);

        $response->assertStatus(422);
        $response->assertJson(['message' => 'The given data was invalid.']);
    }
}