# Eloquent API Beanstalkd Usage

Eloquent is a powerful ORM (Object-Relational Mapping) system that simplifies the interaction between PHP applications and databases. In this section, we'll explore how to use Eloquent with Beanstalkd as our database connection.

## Installing Beanstalkd

Firstly, you need to install Beanstalkd on your server. This can be done via a package manager like Composer or by downloading it directly from the official website.

## Integrating Beanstalkd with Laravel

To integrate Beanstalkd with Eloquent in Laravel, we'll use the `DatabaseServiceProvider` class. In this class, we're binding the `beanstalk` client to our application and configuring Eloquent to use Beanstalkd as its database connection.

```php
EloquentBuilder::build($this->app->make('database'))
    ->defaultConnection('beanstalk')
    ->setPurging(false)
    ->disableBatchSize()
    ->build();
```

This configuration tells Eloquent to connect to the `beanstalk` database and use Beanstalkd as its connection.

## Testing Beanstalkd Integration

To test our integration, we'll write a few tests. The first test checks that the `beanstalk` client is properly bound to our application. The second test verifies that Eloquent uses the correct database connection when building queries.

```php
public function testEloquentBuilderBuildsBeanstalkClient()
{
    $this->app->bind('beanstalk', function ($app) {
        return new Client();
    });

    // ...
}

public function testEloquentBuilderUsesCorrectDatabaseConnection()
{
    \Illuminate\Database\Eloquent\Builder::defaultConnection('beanstalk');

    // ...
}
```

By following these steps and configuring our Laravel application to use Beanstalkd, we've successfully integrated Eloquent with this powerful job queue system.