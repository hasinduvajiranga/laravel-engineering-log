// File: app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Arr;

class UserController extends Controller
{
    public function getUser(Request $request)
    {
        $retryCount = 0;

        while ($retryCount < 3) {
            try {
                // Make API request with Eloquent
                $user = Http::withAuth($request->user())->get('https://api.example.com/users/' . $request->input('id'))->json();

                return response()->json(['user' => $user]);
            } catch (HttpException $e) {
                if ($e->getStatusCode() !== 429) {
                    throw $e;
                }

                // Add jitter to retry interval
                sleep(rand(500, 1500) / 1000);

                $retryCount++;
            }
        }

        return response()->json(['error' => 'Failed to retrieve user'], 404);
    }
}