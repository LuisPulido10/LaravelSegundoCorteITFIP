<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(){
        return view('auth.login');
    }

    public function login(Request $request){
        $request->validate([
            'correo' => 'required',
            'password' => 'required',
        ]);

        $credentials = [
            'email' => $request->correo,
            'password' => $request->password
        ];

        //attempt es una funcion que realiza el login automaticamente 
        if(Auth::attempt($credentials)){
            //se reirecciona a una nueva vista , que luego se protege con middleware

            return redirect('/home');


        }else{
            return back()->with('error', 'Usuario y/o contraseña incorrecta');
        }
    }
}
