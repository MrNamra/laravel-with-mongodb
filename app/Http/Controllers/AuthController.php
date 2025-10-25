<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
      try {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8,max:64, confirmed'
        ]);

        $user = User::create([
          'name' => $data['name'],
          'email' => $data['email'],
          'password' => bcrypt($data['password']),
        ]);
        return $user;
      } catch (Exception $e) {
        return $e->getMessage();
      }
    }
    public function login(Request $request)
    {
      try {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if(! Auth::attempt($request->only('email', 'password'))) {
          return json_encode(['error' => 'data not found']);
        }
        
        $user = Auth::user();
        $token = $user->createToken('MyApp', ['*'])->plainTextToken;

        return response()->json([
          'data' => $user,
          'token' => $token
        ]);

      } catch (Exception $e) {
        return $e->getMessage();
      }
    }
}
