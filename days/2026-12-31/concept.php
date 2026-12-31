// File: app/Providers/EloquentServiceProvider.php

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
            // Handle the signal when the model is queued
            echo "Model {$model->getTable()} has been queued.\n";
        });
    }
}
```

```php
// File: app/Models/User.php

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