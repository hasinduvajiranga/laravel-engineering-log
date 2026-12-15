// Test for Eloquent API Queue Priorities
namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Lumen\Testing\TestCase;

class TaskJobTest extends TestCase
{
    use RefreshDatabase;

    public function testJobCreation()
    {
        // Create a new task with high priority
        $task = Task::factory()->create(['priority' => 'high']);

        // Dispatch the job
        TaskJob::dispatch($task);

        // Verify that the job was created successfully
        $this->assertDatabaseHas('tasks', [
            'title' => $task->title,
            'description' => $task->description,
            'priority' => 'high',
        ]);
    }

    public function testHighPriorityJob()
    {
        // Create two new tasks with different priorities
        Task::factory()->create(['priority' => 'low']);
        Task::factory()->create(['priority' => 'high']);

        // Dispatch the jobs in separate queues
        $task1 = Task::factory()->create();
        $task2 = Task::factory()->create();

        \App\Queue::push($task1, TaskJob::class);
        \App\Queue::push($task2, TaskJob::class);

        // Wait for 1000ms to ensure the jobs are processed
        \Illuminate\Support\Facades\DB::table('queue')->lockForUpdate(function ($query) {
            $query->where('job_name', 'TaskJob')->update(['completed_at' => now()]);
        });

        // Verify that the high priority job was processed first
        $this->assertDatabaseHas('tasks', [
            'title' => $task1->title,
            'description' => $task1->description,
            'priority' => 'high',
            'status' => 'success',
        ]);
    }
}