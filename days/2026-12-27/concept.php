// File: app/Workers/ApiQueueWorker.php

namespace App\Workers;

use Illuminate\Support\Facades\Queue;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Laravel\Laravel\EloquentWorker;

class ApiQueueWorker extends EloquentWorker implements ShouldBeUnique
{
    protected $connection = 'queue';

    public function handle($job)
    {
        // Process the job here
        $data = json_decode($job->payload, true);
        
        // Update the relevant model
        $model = app('App\Models\\' . $job->model_name);
        $model->update([
            'field1' => $data['field1'],
            'field2' => $data['field2']
        ]);

        return 'Job processed successfully';
    }

    public function __construct()
    {
        parent::__construct();
        Queue::disk('queue')->release();
    }
}