<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class RegistroController extends Controller
{
    public function index(){
        return view('auth.registro');
    }


    public function store(Request $request){
        //validar los datos
        //dd($request);

        $request->validate([
            'nombre' => 'required',
            'correo' => 'required',
            'password' => 'required'
        ],[

            'nombre.required' => 'Bobo el que no ponga el nombre',
            'correo.required' => 'Pendejo no tienes correo? colocalo entonces',
            'password.required' => 'Pon la contraseña culero'
        ]);

        try {
            User::create([
                'name' => $request->nombre,
                'email' => $request->correo,
                'password' => bcrypt($request->password),

            ]);
            return back()->with('success', 'Registro exitoso');

        } catch (\Throwable $th) {
            return back()->with('error', 'Hubo un error al registrar el usuario'. $th->getMessage());
        }


    }

}
