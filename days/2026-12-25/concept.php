// File: app/Services/EloquentApiService.php

namespace App\Services;

use Illuminate\Support\Facades\Queue;
use Laravel\Spark\SparkException;
use Lyrax\Models\User;

class EloquentApiService
{
    private $userModel;

    public function __construct(User $ userModel)
    {
        $this->userModel = $userModel;
    }

    public function createUser($data)
    {
        try {
            // Use queue to create user in background
            Queue::push(new CreateUserService($this->userModel, $data));
        } catch (SparkException $e) {
            // Handle Spark exceptions
            Log::error($e->getMessage());
        }
    }

    public function getUser($id)
    {
        return $this->userModel->find($id);
    }

    private class CreateUserService extends QueueJob
    {
        use InteractsWithQueue;

        private $userModel;
        private $data;

        public function __construct(User $userModel, array $data)
        {
            $this->userModel = $userModel;
            $this->data = $data;
        }

        protected $failedJobs = [];

        public function handle()
        {
            // Create user logic
            $user = $this->userModel->create($this->data);
            Log::info('User created successfully');
        }
    }
}