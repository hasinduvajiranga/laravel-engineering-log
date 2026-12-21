use Tests\TestCase;
use App\Jobs\EloquentApiRetryJob;

class EloquentApiRetryJobTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Create a test model and data
        $this->model = new \App\Models\TestModel();
        $this->data = [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com'
        ];

        // Set up the retry job
        EloquentApiRetryJob::dispatch($this->model, $this->data);
    }

    public function testretry_job()
    {
        // Simulate a failed operation by throwing an exception
        \Exception::simulate();

        // Assert that the retry job was executed correctly
        $this->assertCount(1, EloquentApiRetryJob::all());
        $job = EloquentApiRetryJob::find(0);
        $this->assertEquals($this->model, $job->model);
        $this->assertEquals($this->data, $job->data);

        // Assert that the model was successfully updated
        $this->assertEquals('John Doe', \App\Models\TestModel::where('name', 'John Doe')->first()->name);
    }

    public function testretry_job_all_retries_fail()
    {
        // Simulate all retries failing by throwing an exception on each attempt
        for ($i = 0; $i < 3; $i++) {
            \Exception::simulate();
        }

        // Assert that the retry job throws an exception
        $this->expectException(\Exception::class);

        // Attempt to execute the retry job again
        EloquentApiRetryJob::dispatch($this->model, $this->data);
    }
}