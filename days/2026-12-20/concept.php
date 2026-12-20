// File: app/Exceptions/FailedJobException.php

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

// File: app/Exceptions/FailedQueueException.php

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

// File: app/Exceptions/FailedJobLog.php

namespace App\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;

class FailedJobLog
{
    public static function log(FailedJobException $e, $level = 'error')
    {
        Log::info($e->getMessage(), ['exception' => get_class($e)]);
    }

    public static function logForQueue(FailedQueueException $e, $level = 'error')
    {
        Log::warning($e->getMessage(), ['exception' => get_class($e)]);
    }
}