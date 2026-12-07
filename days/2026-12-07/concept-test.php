// tests/Feature/MessagesControllerTest.php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Message;
use App\Services\MessageBrokerService;

class MessagesControllerTest extends TestCase
{
    public function testGetAllMessages()
    {
        $this->withoutExceptionHandling();

        // Simulate a successful message retrieval from RabbitMQ
        $message = new Message();
        $message->title = 'Test Message';
        $message->body = 'This is a test message.';
        $message->status = MessageStatus::PENDING;
        $this->messageBrokerService->addMessage($message);

        $response = $this->get(route('messages.index'));

        $response->assertJson([
            'data' => [
                ['title' => 'Test Message', 'body' => 'This is a test message.', 'status' => 'pending'],
            ],
        ]);
    }

    public function testStoreMessage()
    {
        $this->withoutExceptionHandling();

        // Simulate a successful message creation and sending to RabbitMQ
        $response = $this->post(route('messages.store'), ['title' => 'New Message', 'body' => 'This is a new message.']);

        $response->assertJson(['message' => 'Message created successfully'], 201);
    }

    public function testUpdateMessage()
    {
        $this->withoutExceptionHandling();

        // Simulate a successful message retrieval from RabbitMQ
        $message = Message::first();

        // Update the message with new data
        $message->title = 'Updated Test Message';
        $message->body = 'This is an updated test message.';

        // Simulate a successful message update and sending to RabbitMQ
        $response = $this->put(route('messages.update', ['id' => $message->id]), [
            'title' => $message->title,
            'body' => $message->body,
        ]);

        $response->assertJson(['message' => 'Message updated successfully'], 200);
    }

    public function testDeleteMessage()
    {
        $this->withoutExceptionHandling();

        // Simulate a successful message retrieval from RabbitMQ
        $message = Message::first();

        // Delete the message from RabbitMQ
        $response = $this->delete(route('messages.destroy', ['id' => $message->id]));

        $response->assertJson(['message' => 'Message deleted successfully'], 204);
    }
}