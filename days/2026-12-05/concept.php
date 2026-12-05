// File: app/Exceptions/EloquentApiException.php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpKernel\Exception\HTTPException;
use Throwable;

class EloquentApiException extends HTTPException
{
    use ThrowsException;

    public function __construct(string $message, int $code = 0, \Throwable $e = null)
    {
        parent::__construct($message, $code, $e);
    }
}
```

```php
// File: app/Services/EloquentApiService.php

namespace App\Services;

use Illuminate\Support\Facades\Bus;
use Laravel\Lumen\Http\Request;
use App\Exceptions\EloquentApiException;

class EloquentApiService
{
    private $model;

    public function __construct($model)
    {
        $this->model = $model;
    }

    public function find($id): ?object
    {
        try {
            return $this->model->find($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw new EloquentApiException('Resource not found', 404, $e);
        }
    }
}
```

```php
// File: app/Services/EloquentApiService.php (continued)

namespace App\Services;

use Illuminate\Support\Facades\Bus;
use Laravel\Lumen\Http\Request;
use App\Exceptions\EloquentApiException;

class EloquentApiService
{
    private $model;

    public function __construct($model)
    {
        $this->model = $model;
    }

    public function create(array $data): object
    {
        try {
            return $this->model->create($data);
        } catch (\Illuminate\Database\QueryException $e) {
            throw new EloquentApiException('Failed to create resource', 400, $e);
        }
    }

    public function update($id, array $data): ?object
    {
        try {
            return $this->model->find($id)->update($data);
        } catch (\Illuminate\Database\QueryException $e) {
            throw new EloquentApiException('Failed to update resource', 400, $e);
        }
    }

    public function delete($id): void
    {
        try {
            $this->model->find($id)->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            throw new EloquentApiException('Failed to delete resource', 400, $e);
        }
    }
}