// tests/Feature/QueueThrottleTest.php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;
use App\Events\Throttled;
use App\Services\ThrottleService;

class QueueThrottleTest extends TestCase
{
    use RefreshDatabase;

    public function testQueueTaskIsThrottled()
    {
        // Simulate a request to execute the task
        $response = $this->post('/task', ['data' => 'Hello, World!']);

        // Verify that the task was throttled
        $this->assertJson(['error' => 'Task throttled'], $response->json());
    }

    public function testThrottlingCounterIsIncremented()
    {
        // Simulate multiple requests to execute the task
        for ($i = 0; $i < 10; $i++) {
            $this->post('/task', ['data' => 'Hello, World!']);
        }

        // Verify that the throttling counter was incremented correctly
        $counter = app('config')->get('queue.throttle.counter');
        $this->assertEquals(3, $counter);
    }
}