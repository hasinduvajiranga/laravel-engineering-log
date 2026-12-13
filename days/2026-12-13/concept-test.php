// File: tests/Feature/EloquentQueueServiceProviderTest.php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Providers\EloquentQueueServiceProvider;
use Illuminate\Support\Facades\Queue;

class EloquentQueueServiceProviderTest extends TestCase
{
    use DatabaseMigrations, WithFaker;

    public function testQueueDriverIsRegistered()
    {
        $this->assertTrue(Queue::driver('database')->exists());
    }

    public function testQueueTableAndConnectionAreSet()
    {
        $queue = Queue::driver('database');
        $this->assertEquals(config('queue.table'), $queue->getTable());
        $this->assertEquals(DB::connection(), $queue->getConnection());
    }
}