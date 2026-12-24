use App\Models\ApiQueues;
use App\Models\QueueMetric;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class ApiQueuesTest extends TestCase
{
    use DatabaseMigrations;

    public function testApiQueues()
    {
        $apiQueue = new ApiQueues();
        $apiQueue->queue_name = 'test_queue';
        $apiQueue->save();

        $queueMetric = new QueueMetric();
        $queueMetric->queue_name = 'test_queue';
        $queueMetric->success_count = 10;
        $queueMetric->failed_count = 2;
        $queueMetric->timeout_count = 1;

        // Create a new queue with the test queue
        Queue::delay(1000)->enqueue(new ClassB);

        // Retrieve the created queue metric instance
        $metric = $apiQueue->queueMetrics()->where('queue_name', 'test_queue')->first();

        $this->assertEquals($metric->success_count, 10);
        $this->assertEquals($metric->failed_count, 2);
        $this->assertEquals($metric->timeout_count, 1);

        // Update the queue metric
        $metric->success_count = 15;
        $metric->save();

        $updatedMetric = $apiQueue->queueMetrics()->where('queue_name', 'test_queue')->first();
        $this->assertEquals($updatedMetric->success_count, 15);
    }
}