// File: tests/Feature/Exceptions/FailureTest.php

namespace Tests\Feature\Exceptions;

use App\Exceptions\FailedJobException;
use App\Exceptions\FailedQueueException;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\TestCase;

class FailureTest extends TestCase
{
    use DatabaseMigrations;

    public function testFailedJob()
    {
        $job = new \App\Jobs\SampleJob(['some' => 'data']);

        try {
            $this->makeFailed($job);
        } catch (FailedJobException $e) {
            $this->assertEquals('Failed job: SampleJob', $e->getMessage());
        }
    }

    public function testFailedQueue()
    {
        $job = new \App\Jobs\SampleJob(['some' => 'data']);

        try {
            $this->makeFailedForQueue($job);
        } catch (FailedQueueException $e) {
            $this->assertEquals('Failed queue job: SampleJob', $e->getMessage());
        }
    }

    private function makeFailed(\App\Jobs\SampleJob $job)
    {
        throw new FailedJobException($job);
    }

    private function makeFailedForQueue(\App\Jobs\SampleJob $job)
    {
        throw new FailedQueueException($job);
    }
}