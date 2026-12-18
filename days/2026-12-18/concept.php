// File: app/Models/Post.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Queue;

class Post extends Model
{
    protected $fillable = ['title', 'content'];

    public function enqueueForDelay($delay)
    {
        Queue::delay($delay)->push($this);
    }
}

// File: app/Services/PostService.php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Facades\Queue;

class PostService
{
    public function processPosts()
    {
        $posts = Post::where('status', 'pending')->get();

        foreach ($posts as $post) {
            $post->enqueueForDelay(env('APP_DELAY_IN_SECONDS'));
        }
    }
}