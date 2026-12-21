namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\MustRewind;

class EloquentApiRetryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, MustRewind;

    protected $retryCount = 0;
    protected $maxAttempts = 3;
    protected $model;
    protected $data;

    public function __construct($model, $data)
    {
        $this->model = $model;
        $this->data = $data;
    }

    public function handle()
    {
        if ($this->retryCount < $this->maxAttempts) {
            try {
                // Attempt to retry the operation
                $this->model->fill($this->data);
                $this->model->save();
            } catch (\Exception $e) {
                // Log the exception and increment the retry count
                \Log::error('Retry failed', ['exception' => $e]);
                $this->retryCount++;
                sleep(5); // Wait 5 seconds before retrying
            }
        } else {
            // If all retries fail, log the error and return a failure response
            \Log::error('All retries failed', ['data' => $this->model]);
            throw new \Exception('All retries failed');
        }
    }
}