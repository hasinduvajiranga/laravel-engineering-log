// File: app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Product extends Model
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'description',
        'price',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}

// File: app/Models\OrderItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class OrderItem extends Model
{
    use HasApiTokens;

    protected $fillable = [
        'product_id',
        'quantity',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

// File: app/Services/ProductService.php

namespace App\Services;

use Illuminate\Support\Facades\Queue;
use App\Models\Product;

class ProductService
{
    public function createProduct($data)
    {
        $product = new Product();
        $product->name = $data['name'];
        $product->description = $data['description'];
        $product->price = $data['price'];

        // Use the database connection for Eloquent model
        $product->save();

        // Create an order item and save it to the queue
        $orderItem = new OrderItem();
        $orderItem->product_id = $product->id;
        $orderItem->quantity = 1;

        Queue::push(new ProductCreated($orderItem));

        return $product->id;
    }
}

// File: app/Jobs/ProductCreated.php

namespace App\Jobs;

use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\OrderItem;

class ProductCreated implements ShouldQueue
{
    use SerializesModels;

    public $orderItem;

    public function __construct(OrderItem $orderItem)
    {
        $this->orderItem = $orderItem;
    }

    public function handle()
    {
        // Process the order item logic here, e.g., update the order status
        echo "Product created and order item processed\n";
    }
}