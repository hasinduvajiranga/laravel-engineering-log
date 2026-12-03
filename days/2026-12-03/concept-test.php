// Test the API bulkhead implementation
namespace App\Tests\Models;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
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
}