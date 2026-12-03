# Eloquent API Bulkheads

Eloquent's query builder provides a simple way to implement API bulkheads in Laravel applications. The `findOr fail` method checks if the requested resource exists before attempting to retrieve it.

When using Eloquent, you can create an API bulkhead by creating a static method on your model that throws a `ModelNotFoundException` if the requested resource does not exist. This ensures that your application returns a meaningful error message instead of returning a 404 response.

Here's an example implementation:

```php
public static function findOr fail($id)
{
    if (!$user = self::find($id)) {
        throw new ModelNotFoundException("User not found with ID $id");
    }
    return $user;
}
```

In this example, the `findOr` method attempts to retrieve a user instance using Eloquent's query builder. If no matching record is found, it throws a `ModelNotFoundException`.

To test your API bulkhead implementation, you can use PHPUnit's assertions:

```php
public function testFindOrFail()
{
    // Create a new user instance
    $user = new User();
    $user->name = 'John Doe';
    $user->email = 'johndoe@example.com';

    // Save the user to the database
    $user->save();

    // Test that finding a non-existent user throws an exception
    $this->expectException(ModelNotFoundException::class);
    User::findOrFail(1);

    // Test that finding an existing user returns the user instance
    $result = User::findOrFail(1);
    $this->assertInstanceOf(User::class, $result);
}
```

By implementing API bulkheads using Eloquent's query builder, you can ensure that your Laravel application handles errors in a more robust and user-friendly way.