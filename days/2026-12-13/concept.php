// File: app/Providers/EloquentQueueServiceProvider.php

namespace App\Providers;

use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;

class EloquentQueueServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Publishes the queue driver configuration file.
        $this->publishes([
            __DIR__ . '/config/queue.php' => config_path('queue.php'),
        ], 'queue');

        // Register the queue driver with Eloquent.
        Queue::driver('database', [
            'table' => config('queue.table', 'queues'),
            'connection' => DB::connection(),
        ]);
    }

    public function register()
    {
        //
    }
}