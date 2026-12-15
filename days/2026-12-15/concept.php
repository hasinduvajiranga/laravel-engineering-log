// Define the Eloquent model for a task
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Queue;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'priority',
    ];

    public function queue()
    {
        return $this->queue();
    }
}

// Define the Job class for a task
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldBeUnlinkedFromConnection;
use Illuminate\Queue\HostsConnections;

class TaskJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function handle()
    {
        // Perform some action for the task
        echo "Processing task: {$this->task->title}";
    }
}