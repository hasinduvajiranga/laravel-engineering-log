### Eloquent API Queue Retry Limits

When using Laravel's queue system with Eloquent models, it's common to want to implement retry logic for failed job executions. The `retryLimit` and `delay` methods can be used on the model instance to set these limits.

#### Setting the Retry Limit

The `retryLimit` method sets the number of times a job should be retried before it is considered a failure. By default, this value is set to 3, but you can adjust it as needed for your use case.

```php
sendEmail->retryLimit(10); // retry up to 10 times
```

#### Setting the Delay

The `delay` method sets the time in seconds that the job should wait before attempting to execute it again. This allows the job to be retried after a certain amount of time has passed.

```php
sendEmail->delay(30); // delay for 30 seconds
```

By default, Eloquent models will automatically use the queue connection when queuing jobs. However, you can override this behavior by specifying a custom connection when defining the model's `queue` method.

```php
protected $connection = 'api';
```

This allows you to use a specific connection (e.g., `api`) for your Eloquent models' jobs.