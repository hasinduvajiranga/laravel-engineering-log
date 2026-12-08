// src/App/Events/PostCreatedEvent.php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Event\Dispatchable;
use Illuminate\Foundation\Events\Dispatchable as BaseDispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Event\MightBeSent;
use App\Models\Post;

class PostCreatedEvent implements Dispatchable, MightBeSent
{
    use InteractsWithSockets, SerializesModels;
    public $post;

    public function __construct(Post $post)
    {
        $this->post = $post;
    }

    public function handle()
    {
        // Handle the event here, e.g., send a notification
        Log::info("Post created", ['post' => $this->post]);
    }
}