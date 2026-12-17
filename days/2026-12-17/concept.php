To implement queue throttling for an Eloquent API, we'll use the `Illuminate\Support\Facades\Queue` facade and the `Throttle` middleware. We'll also create a custom event listener to handle the queued tasks.

```php
// app/Events/Throttled.php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class Throttled extends Event implements ShouldQueue
{
    use Dispatchable, SerializesModels;

    public $task;

    public function __construct($task)
    {
        $this->task = $task;
    }
}
```

```php
// app/Services/ThrottleService.php

namespace App\Services;

use Illuminate\Support\Facades\Bus;
use App\Events\Throttled;

class ThrottleService
{
    public function executeTask($task)
    {
        Bus::after(static::class, $task);

        // Your business logic here...
        // You can also use the 'retry' method to retry failed tasks

        // For throttling, you can use a simple counter approach
        // where each time the task is executed, it increments a counter
        $counter = app('config')->get('queue.throttle.counter', 0);

        if ($counter < app('config')->get('queue.throttle.limit')) {
            sleep(app('config')->get('queue.throttle.delay'));
            $counter++;
        }

        return true;
    }
}
```

```php
// app/Http/Middleware/Throttle.php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Closure;
use Illuminate\Support\Facades\Queue;

class Throttle extends Middleware
{
    public function handle($request, Closure $next)
    {
        // Get the queue instance from the request
        $queue = $this->app['queue'];

        // Check if the task is already being processed by another thread
        // For simplicity, we'll assume that you're using a simple counter approach
        $counter = Queue::get('throttled-counter');

        // If the task is not yet throttled, execute it and increment the counter
        if ($counter < 3) {
            $result = $next($request);
            Queue::release('throttled-counter');
            return $result;
        }

        // If the task is already being processed, we'll retry it later
        $this->app['queue']->delay('throttled', now()->addMinutes(5))->execute($request);

        return response()->json(['error' => 'Task throttled'], 429);
    }
}