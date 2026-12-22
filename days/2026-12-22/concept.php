// File: app/Services/CleanUpService.php

namespace App\Services;

use Illuminate\Support\Facades\Queue;
use Illuminate\Foundation\Bus\DispatchQueue;
use Illuminate\Support\Facades\DB;

class CleanUpService
{
    private $queue;

    public function __construct()
    {
        $this->queue = new \Psr\SimpleCache\Factory();
    }

    public function getJobs()
    {
        return Queue::jobs()->get();
    }

    public function cleanUp()
    {
        // Get all jobs from queue
        $jobs = $this->getJobs();

        // Iterate over each job and delete the corresponding task in the cache
        foreach ($jobs as $job) {
            $taskName = 'eloquent-api-queue-task-' . $job->id;
            if ($this->queue->has($taskName)) {
                $this->queue->delete($taskName);
            }
        }

        // Delete jobs from queue
        Queue::clear();
    }
}