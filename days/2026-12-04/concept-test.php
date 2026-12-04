// File: tests/Http/ControllerTest.php

namespace Tests\Http;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserControllerTest extends TestCase
{
    use WithFaker, RefreshDatabase;

    public function testGetUserWithJitter()
    {
        $response = $this->actingAs(['user' => ['id' => 1]])->getJson('/api/users/1');

        $response->assertStatus(200);
        $response->assertJsonStructure(['user' => ['id', 'name']]);

        // Verify API request was made with Eloquent
        $this->assertEquals('https://api.example.com/users/' . 1, Http::withAuth($response)->get('GET /users/{id}')->url());
    }

    public function testGetUserWith429()
    {
        // Simulate 429 status code by making multiple requests in a row
        for ($i = 0; $i < 5; $i++) {
            $this->actingAs(['user' => ['id' => 1]])->getJson('/api/users/1');
        }

        $response = $this->actingAs(['user' => ['id' => 1]])->getJson('/api/users/1');

        $response->assertStatus(200);
        $response->assertJsonStructure(['user' => ['id', 'name']]);

        // Verify API request was made with Eloquent
        $this->assertEquals('https://api.example.com/users/' . 1, Http::withAuth($response)->get('GET /users/{id}')->url());
    }
}