// tests/Services/SqsServiceTest.php

namespace Tests\Services;

use App\Services\SqsService;
use Illuminate\Foundation\Testing\TestCase;
use Laravel\Nova\Testcases\DatabaseTestCase;

class SqsServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->sqsService = new SqsService(env('AWS_QUEUE_URL'), env('AWS_TABLE_NAME'));
    }

    public function testSendToSqs()
    {
        $data = ['id' => 1, 'name' => 'John Doe'];
        $this->sqsService->sendToSqs($data);

        $this->assertEquals($data['id'], json_decode(cache()->get('sqs_message'), true)['Data']['id']);
    }

    public function testReceiveFromSqs()
    {
        $this->sqsService->sendToSqs(['id' => 1, 'name' => 'John Doe']);

        $messages = $this->sqsService->receiveFromSqs();

        $this->assertCount(1, $messages);
        $this->assertEquals('John Doe', reset($messages)['name']);
    }
}