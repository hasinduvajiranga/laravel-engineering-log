# Eloquent API Queue Cleanup Policies

When using Eloquent with Laravel's job queueing system, it's essential to implement a cleanup policy to periodically clean up expired or completed jobs. This helps prevent performance issues and ensures the system remains efficient.

Here's an example of how you can implement a simple cleanup service in PHP:

*   **Create a new file**: `app/Services/CleanUpService.php` with the following code:
    ```php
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
```
*   **Create a new test class**: `tests/Services/CleanUpServiceTest.php` with the following code:

```php
// File: tests/Services/CleanUpServiceTest.php

namespace Tests\Services;

use App\Services\CleanUpService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\TestCase;
use Tests\TestCase;

class CleanUpServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected $service;

    public function setUp(): void
    {
        parent::setUp();

        // Seed database with some sample data
        $this->seed('db:seeds');
    }

    public function testCleanUp()
    {
        // Create a new instance of CleanUpService
        $this->service = new CleanUpService();

        // Assert that there are no jobs in the queue before cleaning up
        $jobs = $this->service->getJobs();
        $this->assertCount(0, $jobs);

        // Trigger the clean_up method
        $this->service->cleanUp();

        // Assert that there are still no jobs in the queue after cleaning up
        $jobs = $this->service->getJobs();
        $this->assertCount(0, $jobs);
    }

    public function testCleanUpJobDoesNotExist()
    {
        // Create a new instance of CleanUpService
        $this->service = new CleanUpService();

        // Trigger the clean_up method
        $this->service->cleanUp();

        // Assert that there are still no jobs in the queue after cleaning up
        $jobs = $this->service->getJobs();
        $this->assertCount(0, $jobs);
    }

    public function testCleanUpJobExists()
    {
        // Create a new instance of CleanUpService
        $this->service = new CleanUpService();

        // Create a sample job and add it to the queue
        $job = \Psr\SimpleCache\Factory::make('eloquent-api-queue-task-1');
        Queue::push($job);

        // Assert that there is one job in the queue before cleaning up
        $jobs = $this->service->getJobs();
        $this->assertCount(1, $jobs);

        // Trigger the clean_up method
        $this->service->cleanUp();

        // Assert that there are still jobs in the queue after cleaning up
        $jobs = $this->service->getJobs();
        $this->assertCount(0, $jobs);
    }
}
```

The `CleanUpService` class uses Laravel's job queueing system to clean up expired or completed jobs. It iterates over each job and deletes the corresponding task in the cache using the `Psr\SimpleCache\Factory`. Finally, it clears all jobs from the queue.

In the test file, we create a new instance of `CleanUpService` and test its methods:

*   **testCleanUp**: Tests that there are no jobs in the queue before cleaning up.
*   **testCleanUpJobDoesNotExist**: Tests that triggering the clean_up method doesn't add any new jobs to the queue.
*   **testCleanUpJobExists**: Tests that the clean_up method successfully deletes a job from the queue.