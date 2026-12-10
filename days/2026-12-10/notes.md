# Eloquent API Redis Streams

## Overview
This example demonstrates how to integrate Redis streams with Laravel's Eloquent ORM using the `Publisher` class. The idea is to publish events (e.g., created users) on a Redis stream, allowing for real-time consumption of these events.

## Setup

1.  Install the required packages: `laravel-redis`, `predis/publisher`
2.  Create a Redis connection in your `.env` file.
3.  Define a service class (e.g., `UserService`) that handles publishing on the Redis stream.
4.  Implement an API endpoint to publish created users (e.g., `UserController::publishCreatedUsers`).

## Implementation

1.  In the `User` model, use the `Publisher` class to publish events when a user is created:
    ```php
// src/App/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use LaravelRedis\Publisher;

class User extends Model
{
    protected $redisQueue = 'users';

    public function publish()
    {
        return (new Publisher)->publish($this->id);
    }
}
```

2.  In the `UserService` class, handle publishing on the Redis stream:
    ```php
// src/App\Services/UserService.php

namespace App\Services;

use App\Models\User;
use LaravelRedis\Connection\GenericPUBSUBChannelConnection;
use Redis;

class UserService
{
    private $redisQueue;

    public function __construct(GenericPUBSUBChannelConnection $redisQueue)
    {
        $this->redisQueue = $redisQueue;
    }

    public function publishUser(User $user)
    {
        return $this->redisQueue->publish($user->id);
    }
}
```

3.  In the `UserController` class, implement an API endpoint to publish created users:
    ```php
// app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserService;

class UserController extends Controller
{
    private $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function create(UserRequest $request)
    {
        $user = User::create($request->validated());
        return response()->json(['message' => 'User created successfully'], 201);
    }

    public function publishCreatedUsers()
    {
        $users = User::where('created_at', '<', now()->subHours(1))->get();
        foreach ($users as $user) {
            $this->userService->publishUser($user);
        }
        return response()->json(['message' => 'Created users published'], 200);
    }
}
```

## Testing

1.  Write unit tests to verify the publishing functionality:
    ```php
// tests/Feature/UserControllerTest.php

namespace Tests\Feature;

use App\Models\User;
use App\Http\Controllers\UserController;
use LaravelRedis\Publisher;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use DatabaseMigrations;

    public function testPublishCreatedUsers()
    {
        $this->artisan('migrate');
        $users = User::factory(10)->create();
        $controller = new UserController(new UserService(new GenericPUBSUBChannelConnection(Redis::connection())));
        $response = $controller->publishCreatedUsers();
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertTrue(Redis::get('users')->contains($users->pluck('id')));
    }

    public function testPublishUser()
    {
        $user = User::factory()->create();
        $publisher = new Publisher;
        $publisher->publish($user->id);
        $this->assertEquals(true, Redis::get('users')->contains($user->id));
    }
}
```

This example showcases how to integrate Redis streams with Laravel's Eloquent ORM using the `Publisher` class. It provides a foundation for building real-time event-driven applications.