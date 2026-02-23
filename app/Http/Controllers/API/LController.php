<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
class LController extends Controller
{
     public function User(Request $request){
       
    
    

        $user = User::create([
            "first_name" => $request->first_name,
            "last_name" => $request->last_name,
            "username" => $request->username,
            "email" => $request->email,
            "password" => bcrypt($request->password)
            
        ]);
        $response = [];
        $response["name"] = $user->name;
        $response["email"] = $user->email;
        
        return response()->json([
            "status" => 1,
            "message" => "user registered",
            "data" => $response
        ]);
    }
}
