<?php
namespace App\Http\Controllers;

use App\Mail\SuccessEmail;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|confirmed|min:6|max:15',
            'role_id' => 'required|exists:roles,id',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
    
        // If passes
        $validated = $validator->validated();

        $validated['status'] = 1;

        $validated['password'] = bcrypt($validated['password']);

        $user = User::create($validated);

        return response()->json(['message' => 'User registered successfully'], 201);
    }

    // Login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'errors' => 'Authentication failed',
                'msg'    => 'failed'
            ], 500);
        }

        // Create token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'msg'        => 'success'
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    public function me(Request $request) {
        $user = $request->user();
        return response()->json(['data' => $user], 200);
    }

    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|exists:users,email',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
    
        // If passes
        $validated = $validator->validated();

        $userEmail = $validated['email'];
        $userData  = User::where('email', $userEmail)->first();
        $name      = $userData->name;
        $token     = (string) Str::uuid(); // 16 characters random string
        $url       = url('/api/reset-password/'.$token);

        DB::table('password_reset_tokens')->insert(['email'=>$userEmail, 'token'=>$token, 'created_at'=>date('Y-m-d H:i:s')]);

        Mail::to($userEmail)->send(new PasswordResetMail($name, $url));

        return response()->json(['message' => 'Reset password email sent!']);
    }

    public function resetPassword(Request $request, string $token) {
        if(empty($token)) {
            return response()->json([
                'msg' => 'Token missing!'
            ], 500);
        }

        $tokenInfo = DB::table('password_reset_tokens')->where('token', $token)->first();
        if(empty($tokenInfo)) {
            return response()->json([
                'msg' => 'Invalid token!'
            ], 500);
        }

        $validator = Validator::make($request->all(), [
            'password' => 'required|min:6|max:15|confirmed'
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
    
        // If passes
        $validated = $validator->validated();

        $validated['password'] = bcrypt($validated['password']);
        $userData = User::where('email', $tokenInfo->email)->first();

        $updated = User::where('email', $tokenInfo->email)
            ->update(['password' => $validated['password']]);

        if($updated) {
            DB::table('password_reset_tokens')->where('token', $token)->delete();
            Mail::to($tokenInfo->email)->send(new SuccessEmail($userData->name));
            return response()->json(['message' => 'Password updated successfully!'], 200);
        } else {
            return response()->json([
                'errors' => 'Password reset failed!'
            ], 500);
        }
    }

    public function updatePassword(Request $request) {
        
        $validator = Validator::make($request->all(), [
            'current_password'      => 'required',
            'password'          => 'required|min:8|confirmed',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        // If passes
        $validated = $validator->validated();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json(['message' => 'Entered current password is wrong!'], 500);
        }

        $updated = $user->update([
            'password' => bcrypt($validated['password']),
        ]);

        $name = $user->name;

        if($updated) {
            Mail::to($user->email)->send(new SuccessEmail($name));
            return response()->json(['message' => 'Password updated successfully!'], 200);
        } else {
            return response()->json([
                'errors' => 'Password update failed!'
            ], 500);
        }
    }

}
