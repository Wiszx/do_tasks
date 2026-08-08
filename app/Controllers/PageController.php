<?php
namespace App\Controllers;

class PageController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function tasks()
    {
        return view('tasks'); 
    }

    public function profile()
    {
        return view('profile');
    }
}
