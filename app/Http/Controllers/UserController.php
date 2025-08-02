<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login()
    {
        return view('login');
    }
     public function signup()
    {
        return view('register');
    }
    public function logincheck(Request $request)
    {
        $credential = $request->validate([
            'email'=> 'required|email',
            'password'=> 'required',
        ]);
        if (Auth::attempt($credential)){
            return redirect()->route('dashboard');
        }
    }
    public function registercheck(Request $request)
    {
        $valdationn = $request->validate([
            'name'=> 'required',
            'email'=> 'required|email',
            'password'=> 'required',
        ]);
        $user = USER::Create($valdationn);
        

        return redirect()->route('login');
    }

    public function goDashboard()
    {
        if(Auth::check() && Auth::user()->usertype=='admin'){
            return view('admin.dashboard');
        } 
        else if(Auth::check() && Auth::user()->usertype=='user'){
            return view('dashboard');
    }
}
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
