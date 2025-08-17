<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    function store(Request $request){
        User::create([

            'name' => $request->name,
            'email' =>$request->email,
           'password' => Hash::make($request->password)

        ]);
        return redirect()->route('login');
    }
    

    function login(){
        if(Auth::check()){
            return redirect()->route('welcome');
        }
        return view('login');
    }

      function register(){
        if(Auth::check()){
            return redirect()->route('welcome');
        }
        return view('register');
    }


         function loginPost(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

      $credentials =$request->only('email','password');
      if(Auth::attempt($credentials)){
        return redirect()->intended(route('welcome'))->with('success','Login successful');
        
      }
       return redirect()->route('login')->with('error', 'Wrong login details.');
    }

    function logout(){
        Session::flush();
        Auth::logout();
        return redirect()->route('login');
    }
}

   
