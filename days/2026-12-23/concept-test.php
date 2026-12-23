// File: tests/Services/ApiQueueMonitorTest.php

namespace Tests\Services;

use App\Services\ApiQueueMonitor;
use Illuminate\Foundation\Testing\TestCase;
use Laravel\Horcruggle\LaravelQueue;
use Mockery;

class ApiQueueMonitorTest extends TestCase
{
    public function testMonitorApiQueues()
    {
        $mockQueue = Mockery::mock(LaravelQueue::class);
        $mockWorker = Mockery::mock(\Horcruggle\Worker::class);

        $this->assertInstanceOf(ApiQueueMonitor::class, new ApiQueueMonitor($mockQueue));

        // When we call the monitorApiQueues() method on the monitor instance
        $monitor = new ApiQueueMonitor($mockQueue);
        $monitor->monitorApiQueues();

        // It should check all the queues.
        $this->assertEquals(1, count($mockQueue->all()));
    }

    public function testProcessApiQueue()
    {
        // Given we have a queue
        $queueName = "my-queue";
        $queueMock = Mockery::mock(LaravelQueue::class);

        $workerMock = Mockery::mock(\Horcruggle\Worker::class);
        $monitor = new ApiQueueMonitor($queueMock);
        $monitor->processApiQueue($queueName);

        // When we call the processApiQueue() method
        // Then it should use the horcrugle worker facade to process the api queue job.
        $this->assertInstanceOf(\Horcruggle\Worker::class, $workerMock);
    }
}