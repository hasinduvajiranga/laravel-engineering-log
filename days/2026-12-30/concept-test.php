// File: tests/FeatureTest.php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Sanctum\Laravel Sanctum;
use App\Models\Product;
use Illuminate\Support\Facades\Queue;
use App\Services\ProductService;

class ProductServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function testCreateProduct()
    {
        $productService = new ProductService();

        // Simulate the queue connection being available for a short period (2 seconds)
        sleep(2);

        $response = $this->postJson('api/products', [
            'name' => 'Test Product',
            'description' => 'This is a test product',
            'price' => 10.99,
        ]);

        $this->assertEquals(201, $response->getStatusCode());
        $productResponse = json_decode($response->getBody(), true);
        $productId = $productResponse['data']['id'];

        // Verify the product and order item were created
        $this-> Expect($productService->createProduct(['name' => 'Test Product', 'description' => 'This is a test product', 'price' => 10.99]) == $productId);
    }
}