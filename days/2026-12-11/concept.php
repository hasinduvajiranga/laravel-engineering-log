// app/Services/SqsService.php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Aws\Sqs\SqsClient;

class SqsService
{
    private $sqsClient;
    private $queueUrl;
    private $tableName;

    public function __construct(string $queueUrl, string $tableName)
    {
        $this->sqsClient = new SqsClient([
            'version' => '2012-11-05',
            'region' => env('AWS_REGION'),
            'credentials' => [
                'key' => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
            ],
        ]);

        $this->queueUrl = $queueUrl;
        $this->tableName = $tableName;
    }

    public function sendToSqs($data): void
    {
        $message = ['Data' => json_encode($data)];
        $response = $this->sqsClient->sendMessage([
            'QueueUrl' => $this->queueUrl,
            'MessageBody' => json_encode($message),
            'MessageAttributes' => [
                [
                    'Name' => 'Table',
                    'DataType' => 'String',
                    'StringValue' => $this->tableName,
                ],
            ],
        ]);

        if ($response['ResponseMetadata']['HTTPStatusCode'] === 200) {
            Cache::forget('sqs_queue');
        }
    }

    public function receiveFromSqs(): ?array
    {
        $response = $this->sqsClient->receiveMessage([
            'QueueUrl' => $this->queueUrl,
            'MaxNumberOfMessages' => 10,
            'WaitTimeSeconds' => 20,
        ]);

        if ($response['ResponseMetadata']['HTTPStatusCode'] === 200) {
            $messages = $response['Messages'];
            foreach ($messages as $message) {
                yield json_decode($message['Body'], true);
            }
        }

        return null;
    }
}