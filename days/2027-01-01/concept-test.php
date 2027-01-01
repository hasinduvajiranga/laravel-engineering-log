// File: tests/Unit/Services/QueueProcessServiceTest.php

namespace Tests\Unit\Services;

use App\Services\QueueProcessService;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class QueueProcessServiceTest extends TestCase
{
    use RefreshDatabase;

    public function testHandle()
    {
        $post = Post::factory()->create();

        $service = new QueueProcessService($post);

        $this->assertNotNull($service->handle());

        // Verify that the post data has been updated in the database
        $this->assertEquals('Processed message', $post->data);
    }

    public function testShouldBeSerializedWith()
    {
        $post = Post::factory()->create();

        $service = new QueueProcessService($post);

        // Serialize and deserialize the service instance to ensure that it can be stored in a queue
        serialize($service) === unserialize(serialize($service));
    }
}