<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginSubmit(Request $request)
    {
        echo "Login submetido com sucesso";
    }

    public function logout()
    {
        return "Logout realizado com sucesso";
    }
}
