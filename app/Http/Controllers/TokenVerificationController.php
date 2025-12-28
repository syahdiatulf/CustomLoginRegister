<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 

class TokenVerificationController extends Controller
{
    public function verifyToken($token)
    {
        if (!$token) {
            return response()->json(['error' => 'Token not provided'], 400);
        }
    
        $user = User::where('token', $token)->first();
    
        if ($user) {
            return response()->json(['success' => true, 'user' => $user->toArray()]);
        } else {
            // Token is not valid, return an error response with a 401 status
            return response()->json(['success' => false, 'error' => 'Invalid token'], 401);
        }
    }
}
