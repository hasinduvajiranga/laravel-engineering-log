# Eloquent API Queue Monitoring

In Laravel, when you're using the Horcrugle package for job queueing, you can easily monitor and process your API queues.

When a job is added to a queue in an API request (usually via the `dispatch` method on a controller), you need to check if it has completed successfully. If not, you can manually trigger its execution using the Horcrugle worker facade.

The provided code shows how to monitor and process your API queues using Laravel's Eloquent model for jobs.

### Creating an Instance of the `ApiQueueMonitor`

Firstly, we create a new instance of the `ApiQueueMonitor` class:

```php
$monitor = new ApiQueueMonitor($queue);
```

### Checking All Queues

We can use this instance to monitor all queues:

```php
$monitor->monitorApiQueues();
```

This will output the status and number of jobs in each queue.

### Processing an API Queue Job Manually

If you want to manually trigger a job's execution from your code, you can do so like this:

```php
$monitor->processApiQueue($queueName);
```

Make sure you've properly set up Horcrugle workers and have the connections configured correctly for your queue.