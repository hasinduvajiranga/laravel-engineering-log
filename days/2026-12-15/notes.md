# Eloquent API Queue Priorities

In Laravel, when using the `Queue` facade to dispatch jobs, you can specify priorities for each job. By default, Laravel uses a simple FIFO (First-In-First-Out) approach to process jobs in the queue.

However, with high-priority tasks that require immediate attention, we want to give them precedence over lower-priority tasks. To achieve this, we need to use the `ShouldQueue` interface and implement the `handle` method for our job class.

In our example, we create a new `TaskJob` class that extends `Illuminate\Bus\Queueable` and implements the `ShouldQueue` interface. We also define a constructor to pass in an instance of our Eloquent model (`Task`) when dispatching the job.

To ensure that high-priority jobs are processed before lower-priority ones, we can use Laravel's built-in queue features. In the `testHighPriorityJob` test, we create two new tasks with different priorities and dispatch them separately using the `\App\Queue::push` method. We then wait for 1000ms to ensure that both jobs are processed.

By setting the priority of each task when creating it, we can control which jobs are executed first in the queue. This allows us to handle high-priority tasks more efficiently and effectively.

In addition to using Eloquent models with `Queue` facades, Laravel provides built-in features for managing job queues, such as:

*   **Job Queue**: a default queue name that can be used when dispatching jobs.
*   **Interacting with Queues**: methods for checking job status, retrieving job data, and more.

By utilizing these features, you can efficiently manage job queues and prioritize tasks based on their urgency.