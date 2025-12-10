<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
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

        // get all users from database
        //$users = User::all()->toArray();

        //$userModel = new User();
        //$users = $userModel->all()->toArray();

        // check if user exists in database
        $user = User::where('username', $username)
            ->where('deleted_at', NULL)
            ->first();

        if (!$user) {
            return redirect()
                ->back()
                ->withInput()
                ->with('loginError', 'Credenciais inválidas')
                ->withInput();
        }

        // check password
        if (!password_verify($password, $user->password)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('loginError', 'Credenciais inválidas')
                ->withInput();
        }

        // update last login
        $user->last_login = date('Y-m-d H:i:s');
        $user->save();

        // login user
        session([
            'user' => [
            'id' => $user->id,
            'username' => $user->username,
            ]

        ]);

        //test
        //echo "Login realizado com sucesso";

        return redirect()->to('/');





    }
    public function logout()
    {
        // logout user
        session()->forget('user');
        return redirect()->to('/login');
    }
}
