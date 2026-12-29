// tests/Unit Tests/QueueServiceProviderTest.php

namespace App\Tests\Unit;

use App\Providers\QueueServiceProvider;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\TestCase;

class QueueServiceProviderTest extends TestCase
{
    use DatabaseMigrations, WithFaker;

    /**
     * A basic unit test example.
     *
     * @return void
     */
    public function testQueueTimeout()
    {
        // Create a queue connection with the default timeout
        Queue::connection('database')->timeout(60);

        // Assert the queue timeout is set correctly
        $this->assertEquals(60, Queue::getTimeout());
    }

    /**
     * Test that the custom queue connection has a shorter timeout.
     *
     * @return void
     */
    public function testShortQueueConnection()
    {
        // Create a queue connection with the default timeout
        Queue::connection('database')->timeout(60);

        // Create a new queue connection with the custom short queue settings
        Queue::connection('short-queue');

        // Assert the queue timeout for the short queue connection is set correctly
        $this->assertEquals(15, Queue::getTimeout('short-queue'));
    }
}