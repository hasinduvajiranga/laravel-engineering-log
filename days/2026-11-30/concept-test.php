// tests/Feature/ChaosTest.php

namespace Tests\Feature;

use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Lsapi\LaravelChaos\ChaosEngine;
use Tests\TestCase;

class ChaosTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function testGetAllUsers()
    {
        $this->assertIsInstanceOf(User::class, factory(User::class)->create()->user());
        $this->assertEquals(1, User::count());
    }

    public function testGetUser()
    {
        $user = User::factory()->create();
        $this->assertEquals($user->id, (int) $this->app['request']->input('id'));
        $this->assertInstanceOf(User::class, $this->app['request']->input('data'));
    }

    public function testCreateUser()
    {
        $user = factory(User::class)->make();
        $this->assertEquals($user->id, (int) $this->app['request']->input('data')->id);
        $this->assertTrue($user->save());
        $this->assertEquals(1, User::count());
    }

    public function testUpdateUser()
    {
        $user = factory(User::class)->create();
        $user->name = 'Test User';
        $user->save();
        $this->assertEquals('Test User', (int) $this->app['request']->input('data')->name);
        $this->assertTrue($user->update((int) $this->app['request']->input('data')));
        $this->assertEquals(1, User::count());
    }

    public function testDeleteUser()
    {
        $user = factory(User::class)->create();
        $this->assertEquals($user->id, (int) $this->app['request']->input('id'));
        $this->assertTrue($user->delete());
        $this->assertEquals(0, User::count());
    }

    public function testChaos()
    {
        $chaosex = new ChaosEngine();
        $this->expectException(\Exception::class);
        $chaosex->all();
    }
}