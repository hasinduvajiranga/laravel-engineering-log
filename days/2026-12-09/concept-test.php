// File: tests/Services/Kafka/EloquentApiServiceTest.php

namespace Tests\Services\Kafka;

use App\Services\Kafka\EloquentApiService;
use Laravel\Kafka\Facades\MafkaProducer;
use PHPUnit\Framework\TestCase;

class EloquentApiServiceTest extends TestCase
{
    public function testCreateMessage()
    {
        $producer = app(MafkaProducer::class);
        $service = new EloquentApiService($producer);

        $data = ['id' => 1, 'body' => 'Hello World!'];
        $message = $service->createMessage($data);

        $this->assertEquals($data['id'], $message->id);
        $this->assertEquals($data['body'], $message->body);
    }

    public function testPublishMessage()
    {
        $producer = app(MafkaProducer::class);
        $service = new EloquentApiService($producer);

        $data = ['id' => 1, 'body' => 'Hello World!'];
        $message = $service->createMessage($data);

        $this->assertTrue($producer->isProduced('my_topic', $message->toArray()));
    }
}