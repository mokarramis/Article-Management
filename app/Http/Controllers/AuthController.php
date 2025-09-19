<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    use Response;

    public function index()
    {
      return view('auth.login');
    }

    public function registration()
    {
      
    }

    public function postLogin(Request $request)
    {
      $request->validate([
        'email' => 'required|email',
        'password' => 'required'
      ]);

      $cred = $request->only('email', 'password');

      if (Auth::attempt($cred)) {
        return redirect()->route('dashboard')
                        ->withSuccess('You have Successfully loggedin');
      }

      return redirect()->back()->withSuccess('invalid credentials');
    }

    public function dashboard()
    {
      if (Auth::check()) {
        return view('dashboard');
      }
    }

    public function logout()
    {
      Session::flush();
      Auth::logout();

      return redirect()->route('login');
    }

}
