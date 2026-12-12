<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request){

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::Where('email' , $credentials['email'])->fisrt();

        if(!$user | ! Hash::check($credentials['password'], $user->password)){
            return response()->json(['message' => 'Identifiants incorrects']);
        }

        $token = $user->createToken('mobile-app');


        return response()->json([
            'user'=> $user,
            'token' => $token->planTextToken
        ]);


    }

    public function register(Request $request){
         $data = $request->validate([
            'name' => 'required|string', 
            'email' => 'required|email',
            'password' => 'required',
        ]);


        $user = User::create([
            'name' => $data['name'],
            'email'=> $data['email'],
            'passworld' => Hash::make($data['passworld'])
        ]);


         $token = $user->createToken('mobile-app');

         return response()->json(['user'=> $user, 'token' => $token],201);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message'=> 'Deconexion reussite']);
    }
}
