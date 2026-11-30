// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}

// app/Models/Post.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

// app/Services/UserService.php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Lsapi\LaravelChaos\ChaosEngine;

class UserService
{
    private $chaosex;

    public function __construct(ChaosEngine $chaosex)
    {
        $this->chaosex = $chaosex;
    }

    public function getAllUsers()
    {
        return $this->chaosex->all();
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