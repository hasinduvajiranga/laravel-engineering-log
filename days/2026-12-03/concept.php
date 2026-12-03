// Define a model for users
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    // API bulkhead implementation using Eloquent's query builder
    public static function findOr fail($id)
    {
        if (!$user = self::find($id)) {
            throw new ModelNotFoundException("User not found with ID $id");
        }
        return $user;
    }
}