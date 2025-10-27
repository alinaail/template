<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('index');  
    }

    public function portfolioDetail()
    {
        return view('portfolio-detail');  
    }

    public function login()
    {
        return view('login');  
    }

    public function signup()
    {
        return view('signup');  
    }

    public function resetPassword()
    {
        return view('reset-password');  
    }
}