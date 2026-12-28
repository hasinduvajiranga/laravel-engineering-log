### Eloquent API Queue Memory Limits

When using Laravel's Eloquent API queues, it's essential to consider memory limits to prevent your application from running out of memory.

**Memory Limit Resolver**

The `EloquentApiQueueMemoryLimitResolver` class resolves the memory limit for an Eloquent API queue. It checks if the current memory usage has exceeded a specified threshold (512MB in this example) and throws an exception if it does.

**Exception Handler**

The `EloquentApiQueueMemoryLimitHandler` class handles exceptions related to memory limits. When an exception is thrown, it returns a 429 response with a JSON body indicating that the Eloquent API queue memory limit has been exceeded.

**Testing**

To test the memory limit resolver and exception handler, create a new test case using the `Feature/EloquentApiQueueTest` class. Set the memory limit to 1MB, create a new Eloquent API queue, add a job to the queue, and run the queue. Verify that an exception is thrown when the memory limit is exceeded.

**Conclusion**

By implementing a memory limit resolver and exception handler for Eloquent API queues, you can prevent your application from running out of memory. Always monitor your application's memory usage and adjust the memory limit as needed to ensure optimal performance.