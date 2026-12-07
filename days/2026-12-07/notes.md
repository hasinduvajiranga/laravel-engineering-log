# Eloquent API Message Brokers

Elegant, robust, and scalable message broker integration for Laravel applications.

## Overview
This example demonstrates how to integrate a message broker (RabbitMQ) into a Laravel application using Eloquent models. The `MessageBrokerService` class encapsulates the logic for sending and receiving messages between the application and RabbitMQ.

### Key Components

*   **Message Model**: Represents a message in the application's database, with attributes such as `title`, `body`, and `status`.
*   **Message Broker Service**: Handles communication with RabbitMQ, including adding, retrieving, updating, and deleting messages.
*   **Messages Controller**: Provides API endpoints for managing messages, integrating with the Message Broker Service.

### Integration

To integrate RabbitMQ into your Laravel application:

1.  Install the required packages: `laravel/rabbitmq` and `predis/predis`.
2.  Configure RabbitMQ in your Laravel project using the `config/rabbitmq.php` file.
3.  Create a new Eloquent model (`Message`) to represent messages in the database.
4.  Implement the `MessageBrokerService` class, responsible for interacting with RabbitMQ.
5.  Integrate the Message Broker Service into your application's controllers (e.g., `MessagesController`).

### Example Use Cases

*   **Store a new message**: Send a POST request to `/messages.store` with the message data, which will be persisted in the database and sent to RabbitMQ for processing.
*   **Retrieve all messages**: Send a GET request to `/messages.index`, which will return a list of all messages stored in the database, fetched from RabbitMQ.

### Benefits

*   Decouple your application's business logic from the message broker, promoting scalability and maintainability.
*   Leverage RabbitMQ's features for distributed messaging, such as asynchronous processing and message queues.