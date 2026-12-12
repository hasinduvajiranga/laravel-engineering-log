// tests/Feature/DatabaseServiceProviderTest.php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Providers\DatabaseServiceProvider;

class DatabaseServiceProviderTest extends TestCase
{
    use RefreshDatabase;

    public function testEloquentBuilderBuildsBeanstalkClient()
    {
        $this->app->bind('beanstalk', function ($app) {
            return new Client();
        });

        $serviceProvider = new DatabaseServiceProvider();

        $provider = app(DatabaseServiceProvider::class);

        $client = $provider->getBeanstalkClient();

        $this->assertInstanceOf(Client::class, $client);
    }

    public function testEloquentBuilderUsesCorrectDatabaseConnection()
    {
        \Illuminate\Database\Eloquent\Builder::defaultConnection('beanstalk');

        $serviceProvider = new DatabaseServiceProvider();

        $provider = app(DatabaseServiceProvider::class);

        EloquentBuilder::build($this->app->make('database'))
            ->defaultConnection('beanstalk')
            ->setPurging(false)
            ->disableBatchSize()
            ->build();

        $query = \Illuminate\Database\Eloquent\Builder::quoteIdentifier('beanstalk');

        $this->assertEquals($query, \Illuminate\Database\Eloquent\Builder::getBindings()['beanstalk']);
    }
}