// tests/Feature/UserControllerTest.php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Models\User;
use Pest\Laravel\VCRTestCase;
use Pest\Laravel\PestConfig;
use Pest\Laravel\VcrConfig;

class UserControllerTest extends VCRTestCase
{
    use RefreshDatabase, WithFaker;

    protected function setup(): void
    {
        parent::setup();
        $this->make('users', 10);
    }

    public function test_index()
    {
        $response = $this->get('/api/users');
        $response->assertStatus(200);
        $response->assertJsonCount(10, ['id', 'name', 'email']);
    }

    public function test_store()
    {
        $request = new Request();
        $request->input('name', 'John Doe');
        $request->input('email', 'john.doe@example.com');

        $this->makeRequest('/api/users', $request)
            ->assertStatus(201)
            ->assertJson(['message' => 'User created successfully']);

        $this->assertTrue(User::where('name', 'John Doe')->exists());
    }

    public function test_update()
    {
        $user = User::create(['name' => 'John Doe', 'email' => 'john.doe@example.com']);
        $request = new Request();
        $request->input('name', 'Jane Doe');
        $request->input('email', 'jane.doe@example.com');

        $this->makeRequest('/api/users/' . $user->id, $request)
            ->assertStatus(200)
            ->assertJson(['message' => 'User updated successfully']);

        $user->refresh();
        $this->assertEquals('Jane Doe', $user->name);
        $this->assertEquals('jane.doe@example.com', $user->email);
    }

    public function test_destroy()
    {
        $user = User::create(['name' => 'John Doe', 'email' => 'john.doe@example.com']);

        $response = $this->delete('/api/users/' . $user->id);
        $response->assertStatus(200);

        $this->assertFalse(User::where('id', $user->id)->exists());
    }

    private function makeRequest($path, Request $request)
    {
        $client = $this->makeClient();
        return $client->post('/api/users/' . $path, $request);
    }
}