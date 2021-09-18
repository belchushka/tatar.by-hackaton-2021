<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Http\Resources\UserResourse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $email = $request->get("email");
        $password = $request->get("password");

        $user = User::where("email",$email)->first();
        $user_password = $user->password;

        if(Hash::check($password,$user_password)){
            $token = $user->createToken("Auth")->plainTextToken;
            return response()->json([
               "user"=>$user,
                "token"=>$token
            ], 200);
        }else{
            return response()->json([
                "error"=>"login_failed"
            ],404);
        }
    }

    public function register(RegistrationRequest $request)
    {
        $email = $request->get("email");
        $password = Hash::make($request->get("password"));

        $user = User::create([
            "email"=>$email,
            "password"=>$password
        ]);
        $token = $user->createToken("Auth")->plainTextToken;

        return response()->json([
            "user"=>$user,
            "token"=>$token
        ], 200);

    }

    public function logout(Request $request)
    {
       $user = $request->user();
       $user->token()->revoke();

       return response()->json([
          "status"=>"success"
       ],200);

    }

    public function get_user(Request $request)
    {
        $user = $request->user();

        return response()->json([
            "user"=> $user
        ]);
    }
}
