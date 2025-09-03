<?php
// app/Http/Controllers/Auth/LoginController.php
namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Http; // For API calls

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $controller = new AuthController();
        $response = $controller->login($request);
        $response = json_decode(json_encode($response), true);
        echo "<pre>";
        print_r($response);
        die;
        // Call your API (adjust the URL to match your API)
        

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }
}
