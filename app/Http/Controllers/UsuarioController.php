<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = \App\Models\User::all();
        return view('admin.usuarios.index', compact('usuarios'));
    }
    
    public function store(Request $request)
    {

        $request->validate([
            'name'     => 'required|min:3|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed |max:255',
        ], [
    'name.required'      => 'El nombre es obligatorio.',
    'name.min'           => 'El nombre debe tener al menos 3 caracteres.',
    'email.required'     => 'El correo es obligatorio.',
    'email.email'        => 'Escribe un correo válido.',
    'email.unique'       => 'Ese correo ya está registrado.',
    'password.required'  => 'La contraseña es obligatoria.',
    'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
    'password.confirmed' => 'Las contraseñas no coinciden.',
]);

        
        \App\Models\User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
        ]);


        return redirect()->route('admin.usuarios.index')
            ->with('message', 'Usuario creado correctamente')
            ->with('icon', 'success');
    }

    public function show($id)
    {
        $usuario = \App\Models\User::findOrFail($id);
        return view('admin.usuarios.show', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = \App\Models\User::findOrFail($id);

        $reglas = [
            'name'  => 'required|min:3|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
        ];

   
        if ($request->filled('password')) {
            $reglas['password'] = 'min:8|confirmed|max:255';
        }

     
        $request->validateWithBag('editar', $reglas, [
            'name.required'             => 'El nombre es obligatorio.',
            'name.min'                  => 'El nombre debe tener al menos 3 caracteres.',
            'email.required'            => 'El correo es obligatorio.',
            'email.email'               => 'Escribe un correo válido.',
            'email.unique'              => 'Ese correo ya está registrado.',
            'password.min'              => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed'        => 'Las contraseñas no coinciden.',
        ]);

        $usuario->name  = $request->name;
        $usuario->email = $request->email;

   
        if ($request->filled('password')) {
            $usuario->password = $request->password;
        }

        $usuario->save();

        return redirect()->route('admin.usuarios.index')
            ->with('message', 'Usuario actualizado correctamente')
            ->with('icon', 'success');
    }

    public function destroy(Request $request, $id)
    {
        $usuario = \App\Models\User::findOrFail($id);
        $esSuCuenta = $usuario->id === \Illuminate\Support\Facades\Auth::id();

        $usuario->delete();

        if ($esSuCuenta) {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        return redirect()->route('admin.usuarios.index')
            ->with('message', 'Usuario eliminado correctamente')
            ->with('icon', 'success');
    }
}
