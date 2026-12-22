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