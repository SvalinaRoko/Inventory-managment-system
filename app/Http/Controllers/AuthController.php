<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    function loggedIn() {
        return view('welcome.authWelcome');
    }

    public function process (LoginUserRequest $request) {
      $credentials = $request->only('email', 'password');

          if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            return redirect('welcome/user');
        }

        return back()->withErrors([
            'email' => 'Email is not valid.',
            'password' => 'Password is not valid.',
        ])->onlyInput('email','password');
    }

    public function logout (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
      }

      public function dashboard(){
        $user = Auth::user();

        $name=$user->name;

        return view('dashboard',compact('name'));

      }

      public function create(RegisterUserRequest $request){
        $user = User::create([
          'name'=>$request['name'],
          'surname'=>$request['surname'],
          'email'=>$request['email'],
          'password'=>Hash::make($request['password'])
        ]);

        Auth::login($user);

        return redirect('welcome/user');
      }
}
