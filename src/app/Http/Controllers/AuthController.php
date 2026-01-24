<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register()
    {
    return view('register');
    }

    public function login()
    {
    return view('login');
    }

}

// たぶんadminにAuthRequest $requestが必要（formRequestを使ったバリデーションができていない）