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
        $message = new Message($data);
        DB::table('messages')->insert($message->toArray());
        return $message;
    }

    public function publishMessage(Message $message): void
    {
        $this->producer->send($message->toArray());
    }
}
```

```php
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

```php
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