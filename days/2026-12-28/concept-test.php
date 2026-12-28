// File: tests/Feature/EloquentApiQueueTest.php

namespace Tests\Feature;

use App\Exceptions\EloquentApiQueueMemoryLimitException;
use App\Exceptions\EloquentApiQueueMemoryLimitResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\HttpAuth\AuthenticatableUser;
use TestCase;

class EloquentApiQueueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a new user with an API key
        $user = new AuthenticatableUser();
        $user->save();

        // Get the memory limit resolver
        $resolver = app(EloquentApiQueueMemoryLimitResolver::class);
    }

    public function testEloquentApiQueueMemoryLimit()
    {
        // Set the memory limit to 1MB
        $resolver->memoryLimit = 1000000;

        // Create a new Eloquent API queue
        $queue = new \Illuminate\Queue\Worker($resolver, 'default');

        // Add a job to the queue
        $queue->push(new \App\Jobs\TestJob());

        // Assert that the memory limit was exceeded
        $this->expectException(EloquentApiQueueMemoryLimitException::class);

        // Run the queue
        $queue->run();

        // Verify that no exception was thrown
    }
}