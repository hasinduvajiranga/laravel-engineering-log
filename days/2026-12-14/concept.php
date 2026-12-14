// models/Post.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class Post extends Model
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'title', 'content', 'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

// app/Providers/SyncPostServiceProvider.php

namespace App\Providers;

use Illuminate\Auth\AuthServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class SyncPostServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->registerPolicies();

        // Set up Eloquent API sync queue fallback
        config(['app.sync.queue.fallback' => 'database']);
    }

    public function register()
    {
        //
    }
}

// app/Config/App.php

namespace App\Config;

use Illuminate\Foundation\Application;

class App extends Application
{
    protected $syncQueue = [
        // Default to database for sync queue fallback
        'fallback' => 'database',
    ];
}