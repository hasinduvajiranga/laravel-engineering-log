// File: app/Services/ApiQueueMonitor.php

namespace App\Services;

use Illuminate\Support\Facades\Queue;
use Laravel\Horcruggle\LaravelQueue;
use Illuminate\Support\Facades\Log;

class ApiQueueMonitor
{
    private $queue;

    public function __construct(LaravelQueue $queue)
    {
        $this->queue = $queue;
    }

    public function monitorApiQueues()
    {
        $queues = $this->queue->all();
        
        foreach ($queues as $queue) {
            $jobName = $queue->name;
            $status = $queue->status;

            Log::info("Queue: $jobName - Status: $status");

            // You can also get the number of jobs in each queue and check if they're running
            $numJobs = $this->queue->count($jobName);
            Log::info("Number of Jobs: $jobName - $numJobs");
        }
    }

    public function processApiQueue($queueName)
    {
        // Process the api queue job using horcruggle's worker facade.
        $worker = app(\Horcruggle\Worker::class, ['connections' => 'default']);
        $worker->process($queueName);
    }
}