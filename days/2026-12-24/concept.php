namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Queue;

class ApiQueues extends Model
{
    protected $fillable = ['queue_name', 'status'];

    public function queueMetrics()
    {
        return $this->hasMany(QueueMetric::class);
    }
}

class QueueMetric extends Model
{
    protected $fillable = ['queue_name', 'success_count', 'failed_count', 'timeout_count'];

    public function apiQueues()
    {
        return $this->belongsTo(ApiQueues::class);
    }
}