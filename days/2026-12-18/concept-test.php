// File: tests/PostTest.php

namespace Tests\Models;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\TestCase;
use App\Models\Post;
use Illuminate\Support\Facades\Queue;

class PostTest extends TestCase
{
    use DatabaseMigrations;

    public function testQueueDelayHandling()
    {
        $post = new Post();
        $post->title = 'Test Title';
        $post->content = 'Test Content';

        $post->save();

        // Assert the post has been queued with a delay
        $this->assertNotNull(Queue::get($post->id));

        // Wait for the delay to expire
        sleep(env('APP_DELAY_IN_SECONDS'));

        // Assert the post has been processed
        $this->assertEquals('processed', $post->status);
    }
}