<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required'
        ]);
        
        // Intentar login con el campo 'correo'
        if (Auth::attempt(['correo' => $credentials['correo'], 'contrasena' => $credentials['contrasena']])) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            if ($user->rol === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->rol === 'comerciante') {
                return redirect()->route('comerciante.dashboard');
            } else {
                return redirect()->route('cliente.dashboard');
            }
        }
        
        return back()->withErrors(['correo' => 'Credenciales incorrectas']);
    }
    
    public function showRegister()
    {
        return view('auth.register');
    }
    
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|unique:usuario,correo',
            'contrasena' => 'required|min:4|confirmed',
            'rol' => 'required|in:cliente,comerciante',
            'edad' => 'nullable|integer',
            'genero' => 'nullable|string',
            'telefono' => 'nullable|string|max:20',
            'nombre_tienda' => 'nullable|string|max:100',
            'telefono_contacto' => 'nullable|string|max:20'
        ]);
        
        // Crear usuario
        $user = User::create([
            'nombre' => $validated['nombre'],
            'correo' => $validated['correo'],
            'contrasena' => md5($validated['contrasena']),
            'rol' => $validated['rol']
        ]);
        
        // Guardar en tabla específica
        if ($validated['rol'] === 'comerciante') {
            DB::table('comerciante')->insert([
                'id_usuario' => $user->id_usuario,
                'nombre_tienda' => $validated['nombre_tienda'] ?? 'Mi Tienda',
                'telefono_contacto' => $validated['telefono_contacto'] ?? ''
            ]);
        } else {
            DB::table('cliente')->insert([
                'id_usuario' => $user->id_usuario,
                'edad' => $validated['edad'] ?? null,
                'genero' => $validated['genero'] ?? null,
                'telefono' => $validated['telefono'] ?? null
            ]);
        }
        
        // Iniciar sesión automáticamente
        Auth::login($user);
        $request->session()->regenerate();
        
        if ($validated['rol'] === 'comerciante') {
            return redirect()->route('comerciante.dashboard')->with('success', '¡Bienvenido!');
        }
        
        return redirect()->route('cliente.dashboard')->with('success', '¡Bienvenido a SIPTEL!');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}