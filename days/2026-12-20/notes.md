# Eloquent API Queue Failed Jobs

When working with queue jobs in a Laravel application, it's essential to handle failed jobs properly. In this section, we'll explore how to implement failed job handling for both regular and queue-based jobs using Eloquent models.

### Regular Jobs

For regular jobs, you can create an exception class (`FailedJobException`) that extends the base `Exception` class. This allows you to log the error and display a custom message in the error response.

```php
namespace App\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\AbortException;

class FailedJobException extends Exception
{
    public function __construct($job)
    {
        parent::__construct('Failed job: ' . $job);
    }
}
```

When a regular job fails, you can throw an instance of `FailedJobException` with the failed job's class name as the message.

```php
use App\Exceptions\FailedJobException;

// ...

$job = new \App\Jobs\SampleJob(['some' => 'data']);

try {
    $job->run();
} catch (Exception $e) {
    throw new FailedJobException($job);
}
```

To log and display the error message, you can create a `FailedJobLog` class that handles logging.

```php
namespace App\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;

class FailedJobLog
{
    public static function log(FailedJobException $e, $level = 'error')
    {
        Log::info($e->getMessage(), ['exception' => get_class($e)]);
    }
}
```

### Queue-Based Jobs

For queue-based jobs, you can create a separate exception class (`FailedQueueException`) that extends the base `Exception` class. This allows you to log the error and display a custom message in the response.

```php
namespace App\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Contracts\Queue\ShouldQueue;

class FailedQueueException extends Exception
{
    public function __construct($job)
    {
        parent::__construct('Failed queue job: ' . $job);
    }
}
```

When a queue-based job fails, you can throw an instance of `FailedQueueException` with the failed job's class name as the message.

```php
use App\Exceptions\FailedQueueException;

// ...

$job = new \App\Jobs\SampleJob(['some' => 'data']);

try {
    $this->app->make(\App\Jobs\SampleJob::class)->run();
} catch (Exception $e) {
    throw new FailedQueueException($job);
}
```

To log and display the error message, you can create a `FailedJobLog` class that handles logging.

```php
namespace App\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;

class FailedJobLog
{
    public static function logForQueue(FailedQueueException $e, $level = 'warning')
    {
        Log::warning($e->getMessage(), ['exception' => get_class($e)]);
    }
}
```

By implementing these exception classes and logging mechanisms, you can handle failed jobs properly in your Laravel application.