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

```php
// src/App/Services/UserService.php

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