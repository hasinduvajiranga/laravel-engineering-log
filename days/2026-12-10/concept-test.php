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