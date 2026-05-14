<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Comentario;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    //
    public function store(Request $request, User $user, Post $post)
    {
        // Validación
        $request->validate([
            'comentario' => 'required|max:255',
        ]);

        // Registro
        Comentario::create([
            'user_id' => auth()->user()->id, // Obtener Id de usuario autenticado que comenta
            'post_id' => $post->id,
            'comentario' => $request->comentario
        ]);

        // Redireccionar al usuario
        return back()->with('mensaje', 'Comentario registrado correctamente');
    }
}
