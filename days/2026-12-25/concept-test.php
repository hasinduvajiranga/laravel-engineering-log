// File: tests/Services/EloquentApiServiceTest.php

namespace Tests\Services;

use Illuminate\Support\Facades\Queue;
use Laravel\Spark\SparkException;
use Lyrax\Models\User;
use App\Services\EloquentApiService;
use PHPUnit\Framework\TestCase;

class EloquentApiServiceTest extends TestCase
{
    private $service;

    protected function setUp(): void
    {
        $this->service = new EloquentApiService(new User());
    }

    public function testCreateUser()
    {
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $user = $this->service->createUser($data);
        $this->assertEquals('John Doe', $user->name);
        $this->assertEquals('john@example.com', $user->email);
    }

    public function testGetUser()
    {
        $user = new User();
        $user->id = 1;
        $user->name = 'Jane Doe';
        $user->save();

        $this->service->getUser(1)->assertSame($user);

        // Check failed jobs
        $failedJobs = Queue::failures()->all();
        $this->assertEquals(0, count($failedJobs));
    }

    public function testFailedJobHandling()
    {
        // Mock a Spark exception
        error_log('Mocked Spark exception');

        $this->service->createUser(['name' => 'John Doe', 'email' => 'john@example.com']);

        // Check failed jobs
        $failedJobs = Queue::failures()->all();
        $this->assertEquals(1, count($failedJobs));
    }
}