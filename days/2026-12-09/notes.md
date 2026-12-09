### Eloquent API Kafka Setup

This example demonstrates how to integrate Laravel with Kafka for a real-time API. We will use the `Laravel\Kafka` package to interact with Kafka.

#### Step 1: Create a new service to handle Kafka-related functionality

Create a new service class, e.g., `EloquentApiService`, that extends the `Illuminate\Support\Facades\DB` facade and uses the `Laravel\Kafka\Facades\MafkaProducer` facade.
```markdown
// File: app/Services/Kafka/EloquentApiService.php

namespace App\Services\Kafka;

use Illuminate\Support\Facades\DB;
use Laravel\Kafka\Facades\MafkaProducer;
use Laravel\Kafka\Models\Message;

class EloquentApiService
{
    private $producer;

    public function __construct(MafkaProducer $producer)
    {
        $this->producer = $producer;
    }

    public function createMessage(array $data): Message
    {
        // ...
    }

    public function publishMessage(Message $message): void
    {
        // ...
    }
}
```

#### Step 2: Create a new model to represent the Kafka message

Create a new model class, e.g., `Message`, that extends the `Illuminate\Database\Eloquent\Model` facade and uses the `Laravel\Kafka\Models\Message` facade.
```markdown
// File: app/Models/Message.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Kafka\Models\Message as KafkaMessage;

class Message extends Model
{
    protected $fillable = ['id', 'body'];
}

class KafkaMessage extends KafkaMessage
{
    public function toArray()
    {
        return array_merge(parent::toArray(), [
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
```

#### Step 3: Create a new consumer to listen for messages from Kafka

Create a new service class, e.g., `EloquentApiConsumer`, that extends the `Illuminate\Support\Facades\Log` facade and uses the `Laravel\Kafka\Facades\MafkaConsumer` facade.
```markdown
// File: app/Services/Kafka/EloquentApiConsumer.php

namespace App\Services\Kafka;

use Illuminate\Support\Facades\Log;
use Laravel\Kafka\Facades\MafkaConsumer;

class EloquentApiConsumer
{
    private $consumer;

    public function __construct(MafkaConsumer $consumer)
    {
        $this->consumer = $consumer;
        $this->consumer->listen('my_topic', function (Message $message) {
            Log::info($message->toArray());
        });
    }
}
```

#### Step 4: Test the Eloquent API Kafka setup

Create a new test class, e.g., `EloquentApiServiceTest`, that extends the `PHPUnit\Framework\TestCase` facade and uses the `App\Services\Kafka\EloquentApiService` service.
```markdown
// File: tests/Services/Kafka/EloquentApiServiceTest.php

namespace Tests\Services\Kafka;

use App\Services\Kafka\EloquentApiService;
use Laravel\Kafka\Facades\MafkaProducer;
use PHPUnit\Framework\TestCase;

class EloquentApiServiceTest extends TestCase
{
    public function testCreateMessage()
    {
        // ...
    }

    public function testPublishMessage()
    {
        // ...
    }
}
```

Note: This is just a basic example to demonstrate the Eloquent API Kafka setup. You should adjust the code according to your specific requirements and needs.