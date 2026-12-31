// File: tests/Unit/EloquentServiceProviderTest.php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Tests\TestCase;

class EloquentServiceProviderTest extends TestCase
{
    use DatabaseMigrations, WithFaker;

    public function test_model_queued_signal()
    {
        $this->createModel(User::class);

        // Trigger the signal manually to verify it fires correctly
        DB::statement('SELECT * FROM queue WHERE id = ?', [1]);

        // Verify that the expected message was printed
        $this->assertStringContainsString("Model", stream_get_contents(STDOUT));
    }
}