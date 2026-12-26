# Eloquent API Queue Autoscaling

Eloquent is a powerful ORM in Laravel, providing an efficient way to interact with databases. In this example, we will demonstrate how to use Eloquent to create a queue system that can scale automatically.

## Overview of the System

Our system consists of the following components:

*   **Job Model**: Represents a job to be processed by the queue.
*   **QueueService**: Handles sending jobs and autoscaling the queue.
*   **QueueServiceProvider**: Provides the Queue facade and binds it with the `QueueService` class.

## How it Works

1.  The user sends a new job to the API by calling the `sendJob` method of the `QueueService`.
2.  The `sendJob` method creates a new instance of the `Job` model, saves it to the database, and then pushes it onto the queue.
3.  When an instance of the `Job` model is created, its process ID is set to the last used process ID in the queue (or 1 if no processes have been started yet).
4.  When a new job is added to the queue, it checks if there are any running jobs and increments their process IDs accordingly.
5.  This ensures that each job starts with a unique process ID.

## Autoscaling

The `autoScale` method of the `QueueService` iterates over the last 10 jobs in the database, performs some operation on them (in this example, just incrementing the process ID and retrying if failed), and then increments the process IDs.

This implementation allows you to easily implement autoscaling for your Eloquent-based queue system.