# Eloquent API SQS Configuration
## Overview

In this section, we will explore how to integrate Amazon Simple Queue Service (SQS) with Laravel's Eloquent ORM.

## Prerequisites

* AWS account with SQS queue URL and table name
* Laravel 8.x or higher
* Composer installed

## Steps

1. **Install the required package**: Run `composer require aws/aws-sdk-php-laravel` in your terminal.
2. **Configure AWS credentials**: Set up your AWS credentials as environment variables: `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_REGION`.
3. **Create an SQS service**: Create a new class `SqsService.php` with the provided code snippet.
4. **Use the SQS service in your API controller**: Inject the `SqsService` instance into your API controller and use its methods to send messages to SQS or receive messages from SQS.

## Example Use Case

```php
// app/Http/Controllers/SqsController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SqsService;

class SqsController extends Controller
{
    private $sqsService;

    public function __construct(SqsService $sqsService)
    {
        $this->sqsService = $sqsService;
    }

    public function sendToSqs(Request $request)
    {
        $data = $request->input('data');
        $this->sqsService->sendToSqs($data);
        return response()->json(['message' => 'Message sent to SQS']);
    }

    public function receiveFromSqs()
    {
        $messages = $this->sqsService->receiveFromSqs();
        // Process the received messages
        foreach ($messages as $message) {
            echo $message['name'] . "\n";
        }
    }
}
```

```php
// routes/api.php

Route::post('/send-to-sqs', 'SqsController@sendToSqs');
Route::get('/receive-from-sqs', 'SqsController@receiveFromSqs');
```
This is a basic example of how to integrate SQS with Laravel's Eloquent ORM. You can customize and extend it according to your specific requirements.