// app/Exceptions/CircuitBreaker.php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Throwable;

class CircuitBreaker extends Exception
{
    public function __construct(string $message, Throwable $previous = null)
    {
        parent::__construct($message, $previous);
    }
}

// app/Http/Middleware/CircuitBreaker.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Exceptions\CircuitBreaker;

class CircuitBreaker
{
    private const BREAKER_NAME = 'circuit_breaker';

    public function handle(Request $request, Closure $next)
    {
        if (!Cache::has(self::BREAKER_NAME)) {
            Cache::put(self::BREAKER_NAME, new \DateTime(), 60);
            // Reset the circuit breaker
            return $next($request);
        }

        $circuitBreaker = new CircuitBreaker();
        try {
            // Simulate a request to the Eloquent model
            $response = $this->app['http']->get('/api/model');
            if ($response->status() !== 200) {
                throw new \Exception($response->body());
            }
            return $next($request);
        } catch (Throwable $e) {
            // If a request fails, reset the circuit breaker
            Cache::forget(self::BREAKER_NAME);
            throw new CircuitBreaker($e->getMessage(), 0, $e);
        }
    }

    public function reset()
    {
        Cache::delete(self::BREAKER_NAME);
    }
}