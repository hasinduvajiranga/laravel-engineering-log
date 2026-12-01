// File: tests/HttpTest.php

namespace Tests\Http;

use App\Http\Livewire\FaultInjection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\WithWarmup;
use Laravel\Nova\Tests\TestCase;

class FaultInjectionTest extends TestCase
{
    use RefreshDatabase, WithFaker, WithWarmup;

    public function testValidData()
    {
        $component = new FaultInjection();
        $component->name = 'John Doe';
        $component->email = 'john@example.com';

        $component->validate();

        $this->assertEquals('John Doe', app()->make(FaultInjection::class)->validate());
    }

    public function testInvalidName()
    {
        $component = new FaultInjection();
        $component->name = '';
        $component->email = 'john@example.com';

        $this->expectException(\Illuminate\Validation\ValidatorException::class);
        $component->validate();
    }

    public function testInvalidEmail()
    {
        $component = new FaultInjection();
        $component->name = 'John Doe';
        $component->email = '';

        $this->expectException(\Illuminate\Validation\ValidatorException::class);
        $component->validate();
    }
}