<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // Muestra la vista del formulario de Login
    public function showLoginForm()
    {
        return view('auth.login'); 
    }

    // Procesa el inicio de sesión y evalúa el rol (con Auth::attempt)
    public function login(Request $request)
    {
        // Validamos que los campos requeridos vengan en la petición
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Capturamos el correo y la contraseña directamente del formulario
        $credentials = [
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ];

        // Intentamos autenticar con Auth::attempt
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redireccionamiento según el rol del usuario
            if ($user->rol === 'tecnico') {
                return redirect()->route('tecnico.dashboard');
            } elseif ($user->rol === 'analista') {
                return redirect()->route('analista.dashboard');
            } elseif ($user->rol === 'admin') {
                return redirect( )->route('admin.dashboard');
            } elseif ($user->rol === 'usuario' || empty($user->rol)) {
                // Si es un usuario normal registrado por la web
                return redirect()->route('usuario.tickets');
            } else {
                // Por seguridad si el rol no coincide con ninguno autorizado
                Auth::logout();
                return redirect()->route('login')->withErrors(['email' => 'Rol de usuario no autorizado.']);
            }
        }
        
        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->withInput($request->only('email'));
    }

    // Muestra la vista de registro para usuarios normales
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Almacena el nuevo usuario desde el Login (exclusivamente con rol normal)
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => 'usuario', // Corregido a 'rol'
        ]);

        return redirect()->route('login')->with('success', '¡Cuenta creada con éxito! Ya puedes iniciar sesión.');
    }

    // Almacena usuarios creados por el Administrador (permite elegir rol)
    public function storeUserAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'rol' => 'required|in:admin,analista,tecnico',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
        ]);

        return redirect()->route('admin.users')->with('success', '¡Usuario creado con éxito!');
    }

    // Cierra la sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}