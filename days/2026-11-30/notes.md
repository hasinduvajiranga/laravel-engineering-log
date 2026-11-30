# Eloquent API Chaos Engineering

Eloquent API chaos engineering is a technique used to introduce unpredictable behavior in an application's API. This can be achieved by modifying the model's behavior, such as adding or removing fields from the database table.

### Using Lsapi\LaravelChaos library

The Lsapi\LaravelChaos package provides a simple way to add chaos to your application's API. You can create a new instance of `ChaosEngine` and use it to generate random data for your model.

### Introducing Chaos

To introduce chaos into your application, you need to modify the behavior of the model. In this example, we will introduce chaos by throwing an exception when retrieving a user or creating a new user.

```php
use App\Models\User;
use Lsapi\LaravelChaos\ChaosEngine;

class UserService
{
    private $chaosex;

    public function __construct(ChaosEngine $chaosex)
    {
        $this->chaosex = $chaosex;
    }

    public function getUser($id)
    {
        // Introduce Chaos
        if (rand(0, 1) == 1) {
            throw new \Exception('User not found');
        }
        return User::find($id);
    }

    public function createUser(User $user)
    {
        // Introduce Chaos
        if (rand(0, 1) == 1) {
            return false;
        }
        return $this->chaosex->create($user);
    }

    public function updateUser(User $user)
    {
        // Introduce Chaos
        if (rand(0, 1) == 1) {
            return false;
        }
        return $this->chaosex->update($user);
    }

    public function deleteUser($id)
    {
        // Introduce Chaos
        if (rand(0, 1) == 1) {
            throw new \Exception('User not found');
        }
        return User::destroy($id);
    }
}
```

### Testing the Chaos

To test the chaos, we can use the `testChaos` method in our test class.

```php
public function testChaos()
{
    $chaosex = new ChaosEngine();
    $this->expectException(\Exception::class);
    $chaosex->all();
}
```

This will throw an exception when generating random data for the model.