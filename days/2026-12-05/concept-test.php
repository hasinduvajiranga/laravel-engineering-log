// File: tests/Unit/EloquentApiServiceTest.php

namespace Tests\Unit;

use App\Services\EloquentApiService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Mockery;
use Laravel\Lumen\TestCase;
use Mockery;
use Pest\Laravel\Tests\TestCase as PestTestCase;

class EloquentApiServiceTest extends PestTestCase
{
    use DatabaseMigrations, WithFaker;

    public function testFind()
    {
        $model = Mockery::mock(\Illuminate\Database\Eloquent\Model::class);
        $service = new EloquentApiService($model);

        $result = $service->find(1);

        $this->assertInstanceOf(\App\Models\User::class, $result);
        $this->assertEquals(1, $result->id);
    }

    public function testCreate()
    {
        $model = Mockery::mock(\Illuminate\Database\Eloquent\Model::class);
        $service = new EloquentApiService($model);

        $data = ['name' => 'Test User', 'email' => 'test@example.com'];

        $result = $service->create($data);

        $this->assertInstanceOf(\App\Models\User::class, $result);
        $this->assertEquals('Test User', $result->name);
    }

    public function testUpdate()
    {
        $model = Mockery::mock(\Illuminate\Database\Eloquent\Model::class);
        $service = new EloquentApiService($model);

        $data = ['name' => 'Test User Updated'];

        $result = $service->update(1, $data);

        $this->assertInstanceOf(\App\Models\User::class, $result);
        $this->assertEquals('Test User Updated', $result->name);
    }

    public function testDelete()
    {
        $model = Mockery::mock(\Illuminate\Database\Eloquent\Model::class);
        $service = new EloquentApiService($model);

        $service->delete(1);

        $this->assertFalse($model->find(1)->exists());
    }
}