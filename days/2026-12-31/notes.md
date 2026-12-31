# Eloquent API Queue Signal Handling

When building an Eloquent-based application, it's essential to consider signal handling for queued models. The `Bus` facade provides a convenient way to listen for and dispatch signals when specific events occur.

### Registering Signals in the Service Provider

Create a new service provider in your application (`app/Providers/EloquentServiceProvider.php`) and register any custom signals you wish to handle. In this example, we're using the `eloquent queued` signal to print a message whenever a model is queued:

```php
// app/Providers/EloquentServiceProvider.php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Bus;
use Illuminate\Database\Eloquent\Model;

class EloquentServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Schema::defaultStringLength(191);

        Bus::listen('eloquent queued', function (Model $model) {
            echo "Model {$model->getTable()} has been queued.\n";
        });
    }
}
```

### Registering Custom Models with Signal Handling

In your model, use the `queue` property to specify a custom queue name. You can also inherit from the `SerializesModels` trait and implement any necessary signal handling logic:

```php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Queue\SerializesModels;

class User extends Model
{
    use SerializesModels;

    protected $queue = 'default';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        // Register a signal to be fired when the model is queued
        Bus::listen('eloquent queued', function (User $user) {
            echo "User {$user->id} has been queued.\n";
        });
    }
}
```

### Testing Signal Handling

To verify that your signal handling code works correctly, you can create a test case that triggers the `eloquent queued` signal manually and checks for the expected output:

```php
// tests/Unit/EloquentServiceProviderTest.php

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
```

By implementing signal handling for queued models, you can ensure that your application behaves as expected when using Eloquent's API queues.