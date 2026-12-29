// config/queue.php

namespace App\Providers;

use Illuminate\Support\Facades\Queue;
use Illuminate\Foundation\Support\Providers\QueueServiceProvider as ServiceProvider;

class QueueServiceProvider extends ServiceProvider
{
    /**
     * The name of the queue service provider.
     *
     * @var string
     */
    protected $name = 'database';

    /**
     * A list of queue connections to bind.
     *
     * @var array
     */
    protected $connections = [
        'database' => [
            'driver' => 'sqlite',
            'path' => database_path('queue') . '/database.sqlite3',
        ],
    ];

    /**
     * Register any other services to be automatically discovered, bound
     * or contained by this provider.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        // Set the queue timeout in seconds
        Queue::setTimeout(60); // 1 minute

        // Define a custom queue connection with a shorter timeout
        Queue::connection('short-queue', function ($connections) {
            $connections->extend('database');
            $connections->timeout(15); // 15 seconds
        });
    }
}