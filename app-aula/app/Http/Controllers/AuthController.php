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
        // form validation
        $request->validate(
            [
            'text_username' => 'required|email',
            'text_password' => 'required|min:6|max:16',
            ],
            // custom error messages
            [
            'text_username.required' => 'O campo username é obrigatório',
            'text_username.email' => 'O campo username deve ser um email válido',
            'text_password.required' => 'O campo password é obrigatório',
            'text_password.min' => 'O campo password deve ter no mínimo :min caracteres',
            'text_password.max' => 'O campo password deve ter no máximo :max caracteres',
            ]
        );

        // get user input

        $username = $request->input('text_username');
        $password = $request->input('text_password');


        echo $username . "<br>";
        echo $password . "<br>";
    }
    public function logout()
    {
        return "Logout realizado com sucesso";
    }
}
