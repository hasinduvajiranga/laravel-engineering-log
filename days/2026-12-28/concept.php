// File: app/Exceptions/EloquentApiQueueMemoryLimitException.php

namespace App\Exceptions;

use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Laravel\Sanctum\Http\Auth\UnauthorizedException;
use Throwable;

class EloquentApiQueueMemoryLimitException extends Exception
{
    /**
     * Create a new exception instance.
     *
     * @param  string  $message
     * @return void
     */
    public function __construct($message)
    {
        parent::__construct($message);
    }
}
```

```php
// File: app/Exceptions/EloquentApiQueueMemoryLimitHandler.php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class EloquentApiQueueMemoryLimitHandler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        AuthorizationException::class,
        UnauthorizedException::class,
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->registerExceptionHandler(EloquentApiQueueMemoryLimitException::class);
    }

    /**
     * Handle an uncaught exception.
     *
     * @param  \Throwable  $thawable
     * @return \Illuminate\Http\Response
     */
    public function handle(Throwable $thawable)
    {
        if ($thawable instanceof EloquentApiQueueMemoryLimitException) {
            return response()->json(['error' => 'Eloquent API queue memory limit exceeded'], 429);
        }

        return parent::handle($thawable);
    }
}
```

```php
// File: app/Exceptions/EloquentApiQueueMemoryLimitResolver.php

namespace App\Exceptions;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EloquentApiQueueMemoryLimitResolver
{
    /**
     * Resolve the memory limit for an Eloquent API queue.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return int
     */
    public function resolve(Request $request)
    {
        // Get the current memory usage of the application
        $memoryUsage = storage_usage('/tmp');

        // Check if the memory limit has been exceeded
        if ($memoryUsage > 512 * 1024 * 1024) { // 512MB
            throw new EloquentApiQueueMemoryLimitException('Eloquent API queue memory limit exceeded');
        }

        return 300; // default memory limit in seconds
    }
}