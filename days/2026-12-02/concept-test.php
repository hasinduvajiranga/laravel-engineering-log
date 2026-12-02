// tests/Http/Middleware/CircuitBreakerTest.php

namespace Tests\Http\Middleware;

use App\Http\Middleware\CircuitBreaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery as m;
use Pest\PestTestCase;
use Illuminate\Http\Request;
use App\Exceptions\CircuitBreaker;

class CircuitBreakerTest extends PestTestCase
{
    use RefreshDatabase;

    protected function setUp()
    {
        parent::setUp();
        Cache::forget('circuit_breaker');
    }

    public function testReset()
    {
        $middleware = new CircuitBreaker();

        // Simulate a request to the Eloquent model that fails
        $request = new Request();
        $request->headers()->set('Accept', '*/*');
        $response = m::mock($this->app['http'])->shouldReceive('get')->andReturn(new \Illuminate\Http\Response(500, 'Error message'));

        // Create an exception for a failed request
        $exception = new CircuitBreaker('Request to the Eloquent model failed.', 0, null);

        // Assert that the circuit breaker is reset after failing a request
        $middleware->reset();
        self::assertEquals(Cache::has('circuit_breaker'), false);
    }

    public function testResetNotFailing()
    {
        $middleware = new CircuitBreaker();

        // Simulate a successful request to the Eloquent model
        $request = new Request();
        $request->headers()->set('Accept', '*/*');
        m::mock($this->app['http'])->shouldReceive('get')->andReturn(new \Illuminate\Http\Response(200, 'Success message'));

        // Assert that the circuit breaker is not reset after a successful request
        $middleware->reset();
        self::assertEquals(Cache::has('circuit_breaker'), true);
    }
}