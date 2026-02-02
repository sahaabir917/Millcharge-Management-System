<?php

namespace App\Http\Controllers;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{
    public function signup(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|string|unique:users',
            'password' => 'string|confirmed',
            'type' => 'required|string'
        ]);

        $user = new User([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'type' => $request->type
        ]);

        $user->save();

        return response()->json([
            'message' => 'Successfully created user!'
        ], 201);
    }

    public function login(Request $request){

        // $request->validate([
        //     'email' => 'required|string|email',
        //     'password' => 'string',
        //     'remember_me' => 'boolean',
        //     'type' => 'required|string'
        // ]);



        // // if($request->type == '1'){
        //     $credentials = request(['email', 'password']);
        //     if(!Auth::attempt($credentials))
        //         return response()->json([
        //             'message' => 'Unauthorized'
        //         ], 401);
        // // }

        // // else if($request->type == '2'){
        // //     $credentials = request(['email','password']);
           
        // //     if(!Auth::attempt($credentials))
        // //         return response()->json([
        // //             'message' => 'Unauthorized'
        // //         ], 401);
        // // }

        
        // $user = $request->user();
        // $tokenResult = $user->createToken('Personal Access Token');
        // $token = $tokenResult->token;
        // if ($request->remember_me)
        //     $token->expires_at = Carbon::now()->addWeeks(1);
        // $token->save();
        // $userinfo = Auth::user();
        // return response()->json([
        //     'access_token' => $tokenResult->accessToken,
        //     'token_type' => 'Bearer',
        //     'userinfo' => $userinfo,
        //     'expires_at' => Carbon::parse(
        //         $tokenResult->token->expires_at
        //     )->toDateTimeString()
        // ]);


$validator = Validator::make($request->all(),
        [
        'email' => 'required|string|email',
            'password' => 'string',
            'remember_me' => 'boolean',
            'type' => 'required|string'
        ]);
    
    if($validator->fails())
    {
        return response()->json($validator->errors(),400);
    }

    if(!$token = auth()->attempt($validator->validated()))
    {
        return response()->json("Unauthorized");
    }



return $this->respondWithToken($token);

    }


    protected function respondWithToken($token){

     $userinfo =auth()->user();
    return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'userinfo' => $userinfo,
            // 'expires_at' =>  auth()->factory()->getTTL()*60,
        ]
    );
    }

    public function logout(Request $request){
        $request->user()->token()->revoke();
        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }

    public function user(Request $request){
        return response()->json($request->user());
    }
}