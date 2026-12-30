# Eloquent API Queue Graceful Shutdown

When building APIs with Laravel, it's essential to ensure that your application remains in a stable state during shutdown or unhandled errors.

Using the Eloquent API Queue feature allows us to decouple our business logic from the main request cycle. When creating products and order items, we push jobs onto the queue using the `ProductService` class. The `ProductCreated` job then processes the created order item logic.

To achieve a graceful shutdown, we need to make sure that any pending jobs are completed before shutting down the application.

In our example, we use Laravel's built-in Queue facade (`Queue::push`) to push the `ProductCreated` job onto the queue when creating a product. The job is then processed by the worker thread during the request cycle.

To implement a graceful shutdown:

*   Run your application and make sure it handles any unhandled errors gracefully.
*   Use Laravel's built-in Queue facade (`Queue::push`) to push jobs onto the queue instead of processing them directly in the `ProductService` class.
*   Make sure that any pending jobs are completed before shutting down the application.

By using Eloquent API Queues and following these best practices, you can ensure a smooth shutdown process for your Laravel applications.