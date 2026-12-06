// tests/Exceptions/DLQHandlerTest.php

namespace Tests\App\ Exceptions;

use App\App\Exceptions\DLQHandler;
use Illuminate\Http\Request;
use Mockery as m;
use PHPUnit\Framework\TestCase;

class DLQHandlerTest extends TestCase
{
    public function testHandleDeadLetterException()
    {
        $dlqHandler = new DLQHandler();

        $request = new Request();
        $deadLetterException = new DeadLetterException('Message', 500);

        $this->assertEquals(500, $dlqHandler->handle($request, $deadLetterException));
    }

    public function testHandleDLQException()
    {
        $dlqHandler = new DLQHandler();

        $request = new Request();
        $dlqException = new DLQException('Message', 500, 'Reason');

        $this->assertEquals(500, $dlqHandler->handle($request, $dlqException));
        $this->assertEquals('Reason', $dlqException->getReason());
    }

    public function testHandleWorkerException()
    {
        $dlqHandler = new DLQHandler();

        $request = new Request();
        $workerException = new WorkerException(new Exception());

        $this->expectException(WorkerException::class);
        $dlqHandler->handle($request, $workerException);
    }
}