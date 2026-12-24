# Eloquent API Queue Metrics

In a Laravel application, you may want to track the performance of your queues, including the number of successful, failed, and timed-out jobs. You can use Eloquent to create a model that stores these metrics.

Firstly, let's define two new models: `ApiQueues` and `QueueMetric`. The `ApiQueues` model will store the queue names and their corresponding metrics, while the `QueueMetric` model will store the individual metric data.

Next, you'll want to create a migration for these new tables. In your `database/migrations` directory, add a new file named `2023_12_01_000000_create_api_queues_table.php`.

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateApiQueuesTable extends Migration
{
    public function up()
    {
        Schema::create('api_queues', function (Blueprint $table) {
            $table->id();
            $table->string('queue_name');
            $table->timestamps();

            // Add the metric columns here
        });
    }

    public function down()
    {
        Schema::dropIfExists('api_queues');
    }
}
```

Now, let's create a migration for the `QueueMetric` table. In your `database/migrations` directory, add a new file named `2023_12_01_000001_create_queue_metric_table.php`.

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateQueueMetricTable extends Migration
{
    public function up()
    {
        Schema::create('queue_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('queue_name');
            $table->integer('success_count');
            $table->integer('failed_count');
            $table->integer('timeout_count');
            $table->timestamps();

            // Add the foreign key here
        });
    }

    public function down()
    {
        Schema::dropIfExists('queue_metrics');
    }
}
```

The `ApiQueues` model will have a `queueMetrics()` method that allows you to retrieve the metrics for a given queue.

```php
public function queueMetrics()
{
    return $this->hasMany(QueueMetric::class);
}
```

The `QueueMetric` model will have an `apiQueues()` method that allows you to retrieve the corresponding API queue instance.

```php
public function apiQueues()
{
    return $this->belongsTo(ApiQueues::class);
}
```

To track queue metrics, we'll use the `Queue` facade. We can create a new job that updates the metric data when it's executed. In this example, we'll assume you have a class named `ClassB`.

```php
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class ClassB implements ShouldQueue
{
    use Queueable;

    public function handle()
    {
        // Update the metric data here

        Queue::delay(1000)->enqueue(new ClassC);
    }
}
```

To update the metric data, we'll create a new `ClassC` job that updates the metrics when it's executed.

```php
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class ClassC implements ShouldQueue
{
    use Queueable;

    public function handle()
    {
        // Retrieve the queue metric instance
        $queueMetric = ApiQueues::where('queue_name', 'test_queue')->first();

        // Update the metric data here

        // Save the updated metric data
        $queueMetric->save();
    }
}
```

In conclusion, by using Eloquent to create models for your API queue metrics, you can easily track and update the performance of your queues.