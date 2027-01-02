// File: app/Supervisor.php
namespace App;

use Illuminate\Database\Eloquent\Model;
use LaravelSupervisor\Supervisor;

class Supervisor extends Model
{
    protected $guarded = [];

    public function getConfiguration()
    {
        return [
            'command' => 'supervisor',
            'interval' => 60,
            'user' => config('app.user'),
            'group' => config('app.group'),
            'autorestart' => true,
            'process_type' => 'background',
        ];
    }

    public function getSupervisordConfig()
    {
        return [
            'program:supervisor' => [
                'command' => 'supervisor',
                'autostart' => true,
                'stdout_logfile' => storage_path('supervisor.log'),
                'stderr_logfile' => storage_path('error.log'),
                'process_type' => 'background',
            ],
        ];
    }
}