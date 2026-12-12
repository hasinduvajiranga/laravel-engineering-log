// app/Providers/DatabaseServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\EloquentBuilder;
use Beanstalkd\Client;
use Illuminate\Support\Facades\Beanstalk;

class DatabaseServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->app->bind('beanstalk', function ($app) {
            return new Client();
        });

        EloquentBuilder::build($this->app->make('database'))
            ->defaultConnection('beanstalk')
            ->setPurging(false)
            ->disableBatchSize()
            ->build();
    }

    public function register()
    {
        //
    }
}