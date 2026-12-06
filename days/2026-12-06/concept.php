// src/Exceptions/DeadLetterException.php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;

class DeadLetterException extends Exception
{
    public function __construct(string $message, int $code = 0)
    {
        parent::__construct($message, $code);
    }
}

// src/Exceptions/DLQException.php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;

class DLQException extends DeadLetterException
{
    protected $reason;

    public function __construct(string $message, int $code = 0, ?string $reason)
    {
        parent::__construct($message, $code);
        $this->reason = $reason;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }
}

// src/App/Exceptions/DLQHandler.php

namespace App\App\Exceptions;

use Illuminate\Http\Request;
use League\Pque\Queue\WorkerException;

class DLQHandler
{
    public function handle(Request $request, Exception $e): string
    {
        if ($e instanceof DeadLetterException) {
            return response()->json(['error' => 'Dead Letter Exception'], 500);
        } elseif ($e instanceof DLQException) {
            return response()->json([
                'error' => 'Dead Letter Queue Exception',
                'reason' => $e->getReason(),
            ], 500);
        }

        throw new WorkerException($e);
    }
}