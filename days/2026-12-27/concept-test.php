// File: tests/WorkerApiQueueWorkerTest.php

namespace Tests\Worker;

use Illuminate\Foundation\Testing\TestCase;
use App\Workers\ApiQueueWorker;
use Laravel\Laravel\EloquentWorkerTestCase;
use Mockery as m;

class ApiQueueWorkerTest extends TestCase implements EloquentWorkerTestCase
{
    public function testHandle()
    {
        $worker = new ApiQueueWorker();
        $job = m::mock('App\Jobs\MyJob');
        $job->payload = '{"field1": "value1", "field2": "value2"}';

        $this-> Expect($worker->handle($job))->toBe('Job processed successfully');

        $model = app('App\Models\MyModel');
        $this->Expect($model)->toBeInstanceOf('Illuminate\Database\Eloquent\Model');
    }

    public function testUnique()
    {
        m::mock(ShouldBeUnique::class)
            ->shouldReceive('isUnique')
            ->andReturn(true);

        $worker = new ApiQueueWorker();
        $job = m::mock('App\Jobs\MyJob');

        $this-> Expect($worker)->toBeInstanceOf('Illuminate\Support\Facades\Queue');
    }
}