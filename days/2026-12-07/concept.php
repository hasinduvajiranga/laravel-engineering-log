// app/Http/Controllers/MessagesController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Enums\MessageStatus;
use App\Services\MessageBrokerService;

class MessagesController extends Controller
{
    private $messageBrokerService;

    public function __construct(MessageBrokerService $messageBrokerService)
    {
        $this->messageBrokerService = $messageBrokerService;
    }

    /**
     * Display a listing of all messages.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response()->json($this->messageBrokerService->getAllMessages());
    }

    /**
     * Store a newly created message in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $message = new Message();
        $message->title = $request->input('title');
        $message->body = $request->input('body');
        $message->status = MessageStatus::PENDING;
        $this->messageBrokerService->send($message);

        return response()->json(['message' => 'Message created successfully'], 201);
    }

    /**
     * Display the specified message.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // TODO: Integrate with MessageBrokerService to fetch from RabbitMQ
        return response()->json(['message' => 'TODO: Implement message retrieval from RabbitMQ'], 404);
    }

    /**
     * Update the specified message in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // TODO: Integrate with MessageBrokerService to update from RabbitMQ
        return response()->json(['message' => 'TODO: Implement message update from RabbitMQ'], 404);
    }

    /**
     * Remove the specified message from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // TODO: Integrate with MessageBrokerService to delete from RabbitMQ
        return response()->json(['message' => 'TODO: Implement message deletion from RabbitMQ'], 404);
    }
}