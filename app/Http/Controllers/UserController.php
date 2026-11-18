<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Muestra la vista de gestión de cuentas con contadores en tiempo real.
     */
    public function index()
    {
        // 1. Obtener todos los usuarios de la base de datos
        $users = User::all();

        // 2. Contar analistas y técnicos
        $totalAnalistas = User::where('role', 'analista')->count();
        $totalTecnicos   = User::where('role', 'tecnico')->count();

        // 3. Retornar la vista pasando los datos
        return view('gestion-cuentas', compact('users', 'totalAnalistas', 'totalTecnicos'));
    }

    /**
     * Elimina un usuario de la base de datos.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Evitar que el administrador se elimine a sí mismo
        if (auth()->id() === $user->id) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta actual.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
