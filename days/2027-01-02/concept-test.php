// File: tests/SupervisorTest.php
namespace Tests;

use App\Supervisor;
use LaravelSupervisor\Supervisor as SupervisorClass;
use Illuminate\Foundation\Testing\TestCase;

class SupervisorTest extends TestCase
{
    protected $supervisor;

    public function setUp(): void
    {
        parent::setUp();
        $this->supervisor = new Supervisor();
    }

    public function testGetConfiguration()
    {
        $config = $this->supervisor->getConfiguration();
        $expectedConfig = [
            'command' => 'supervisor',
            'interval' => 60,
            'user' => config('app.user'),
            'group' => config('app.group'),
            'autorestart' => true,
            'process_type' => 'background',
        ];

        $this->assertEquals($expectedConfig, $config);
    }

    public function testGetSupervisordConfig()
    {
        $supervisordConfig = $this->supervisor->getSupervisordConfig();
        $expectedConfig = [
            'program:supervisor' => [
                'command' => 'supervisor',
                'autostart' => true,
                'stdout_logfile' => storage_path('supervisor.log'),
                'stderr_logfile' => storage_path('error.log'),
                'process_type' => 'background',
            ],
        ];

        $this->assertEquals($expectedConfig, $supervisordConfig);
    }
}