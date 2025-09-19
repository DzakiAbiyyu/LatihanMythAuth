<?php

namespace App\Controllers;

class Access extends BaseController
{
    public function index()
    {
        return view('layout/access/authIndex', [
            'judul' => 'Auth System',
            'activeTab' => 'login'
        ]);
    }

    public function login()
    {
        return view('layout/access/authIndex', [
            'judul' => 'Login',
            'activeTab' => 'login'
        ]);
    }

    public function loginDua() 
    {
        return view('layout/access/loginDua');    
    }
    
    public function register()
    {
        return view('layout/access/authIndex', [
            'judul' => 'Register',
            'activeTab' => 'register'
        ]);
    }

    public function forgot()
    {
        return view('layout/access/authIndex', [
            'judul' => 'Forgot Password',
            'activeTab' => 'forgot'
        ]);
    }
}