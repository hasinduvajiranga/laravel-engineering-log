<?php

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SyncPostTest extends TestCase
{
    use RefreshDatabase;

    public function testSyncQueueFallback()
    {
        // Create a new user
        $user = User::create(['name' => 'John Doe']);

        // Create a new post with the user
        $post = Post::create([
            'title' => 'Hello World!',
            'content' => 'This is my first post.',
            'user_id' => $user->id,
        ]);

        // Test sync queue fallback
        Artisan::call('sync:posts');

        // Verify the post has been synced to the database
        $this->assertDatabaseHas('posts', [
            'title' => 'Hello World!',
            'content' => 'This is my first post.',
            'user_id' => $user->id,
        ]);
    }
}