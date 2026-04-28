<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function index(){

    }
    public function login(Request $request){
        //
        
        //validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ],[
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'password.required' => 'Password is required'
        ]);
        
        try{
        $user = User::where('email', $request->email)->first();
       
        if(!$user || !Hash::check($request->password, $user->password)){
             dd("Invalid email or password");
            return back()->withErrors(['email' => 'Invalid email or password']);
        }else{
            //when successfully logiin we initiate the token
            return view('dashboard.index');

        }
        }catch(\Exception $e){
            dd($e->getMessage());
            return back()->withErrors(['error' => 'An error occurred while processing your request']);
        }
        



        
    }
}
