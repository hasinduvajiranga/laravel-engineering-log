// File: app/Models/SendEmail.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\MustBeUniqueOnFailure;

class SendEmail extends Model
{
    use SerializesModels, InteractsWithQueue, MustBeUniqueOnFailure;

    protected $connection = 'api';

    public function queue()
    {
        // Set the retry limit and delay for this model's jobs
        $this->retryLimit(3);
        $this->delay(30); // 30 seconds
    }
}