# Eloquent API Queue Timeout Configuration

In Laravel, you can configure the queue timeout to control how long jobs are allowed to run. By default, the queue timeout is set to 60 seconds for all connections.

However, in certain cases, you may need to adjust the queue timeout for specific queue connections. For example, if you have a job that performs an expensive operation, such as making a large number of API calls, you may want to set a shorter timeout to prevent the job from running indefinitely and consuming system resources.

To configure the queue timeout in Laravel, you can use the `Queue::setTimeout` method in the `config/queue.php` file. For example:
```php
Queue::setTimeout(60);
```
This sets the default queue timeout to 60 seconds for all connections.

You can also define custom queue connections with a different timeout using the `Queue::connection` and `timeout` methods. For example:
```php
Queue::connection('short-queue', function ($connections) {
    $connections->extend('database');
    $connections->timeout(15);
});
```
This defines a new queue connection called "short-queue" that extends the database queue with a timeout of 15 seconds.

In addition to setting the queue timeout, you can also use Laravel's built-in API features to handle queue timeouts. For example, you can use the `Queue::getTimeout` method to retrieve the current queue timeout for a specific connection.

It's worth noting that if a job fails due to a timeout, it will be retried according to the retry configuration defined in the `config/queue.php` file.

By adjusting the queue timeout and using Laravel's built-in API features, you can fine-tune your queue configuration to meet the needs of your specific application.