<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login() {
        return view('admin.index');
    }
    public function register() {
        return view('auth.register');
    }
    public function logout() {
        return view('auth.login');
    }
}
