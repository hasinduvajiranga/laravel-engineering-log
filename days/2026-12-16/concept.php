// File: app/Http/Controllers/Api.php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Queue;
use App\Models\Task;

class ApiController extends Controller
{
    /**
     * Store a new task in the queue.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        // Validate request data
        $validatedData = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
        ]);

        // Create a new task instance
        $task = Task::create($validatedData);

        // Enqueue the task for processing
        Queue::push(new ProcessTask($task));

        return response()->json(['message' => 'Task created successfully'], 201);
    }
}

// File: app/Jobs/ProcessTask.php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldBeUniqued;

class ProcessTask implements ShouldQueue
{
    use Dispatchable, SerializeModels, Queueable;

    private $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Perform task logic here
        $this->task->update(['status' => 'processing']);

        // Simulate some processing time
        sleep(5);

        // Update task status to complete
        $this->task->update(['status' => 'complete']);
    }
}