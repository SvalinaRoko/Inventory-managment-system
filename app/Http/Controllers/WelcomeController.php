<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class WelcomeController extends Controller
{
    function welcome() {
        return view('welcome.userWelcome');
    }
    function register(){
        return view('register');
    }
    function login() {
        return view('login');
    }

    function about() {
        return view('about');
    }
}
