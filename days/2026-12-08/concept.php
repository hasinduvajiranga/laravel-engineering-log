// src/App/Services/RabbitMqService.php

namespace App\Services;

use Illuminate\Support\Facades\RabbitMq;
use App\Models\Post;
use App\Events\PostCreatedEvent;

class RabbitMqService
{
    public function sendPostCreatedNotification(Post $post)
    {
        $this->publishPostCreatedEvent($post);
    }

    private function publishPostCreatedEvent(Post $post)
    {
        $event = new PostCreatedEvent($post);

        RabbitMq::publish(json_encode($event), 'posts.created');
    }
}