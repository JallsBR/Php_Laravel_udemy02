<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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


        //test databese connection
        try{
            DB::connection()->getPdo();
            return "Conexão com o banco de dados realizada com sucesso.";
        } catch (\PDOException $e) {
            return "Erro na conexão com o banco de dados: " . $e->getMessage();
        }
        echo "FIM!";
    }
    public function logout()
    {
        return "Logout realizado com sucesso";
    }
}
