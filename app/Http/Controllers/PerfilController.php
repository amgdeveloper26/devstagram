<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Routing\Controller; // Requerido para el middleware

class PerfilController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('perfil.index');
    }

    public function store(Request $request)
    {
        // Modificar el username en el request
        $request->merge(['username' => Str::slug( $request->username )]);
        
        // Validación
        $request->validate([
            'username' => ['required', 'unique:users,username,' . auth()->user()->id, 'min:3', 'max:20',  'not_in:editar-perfil,twitter'],
            'email' => ['required', 'unique:users,username,' . auth()->user()->id, 'email', 'max:60'],
        ]);

        // Validar imagen
        if ($request->imagen) {
            $imagen = $request->file('imagen');

            // Generar Id único
            $nombreImagen = Str::uuid() . "." . $imagen->extension();

            // Usar Intervention Image
            $manager = ImageManager::usingDriver(Driver::class);
            $imagenServidor = $manager->decode($imagen);
            $imagenServidor->cover(1000, 1000);

            // Si tiene una imagen actual, borrarla
            if (auth()->user()->imagen) {
                $imagen_borrar = public_path('perfiles/' . auth()->user()->imagen);
                if(File::exists($imagen_borrar)) {
                    unlink($imagen_borrar);
                }
            }

            // Subir imagen al servidor
            $imagenPath = public_path('perfiles') . '/' . $nombreImagen;
            $imagenServidor->save($imagenPath);
        }

        // Guardar cambios
        $usuario = User::find(auth()->user()->id);
        $usuario->username = $request->username;
        $usuario->email = $request->email;
        $usuario->imagen = $nombreImagen ?? auth()->user()->imagen ?? null;
        $usuario->save();

        // Redireccionar al usuario
        return redirect()->route('posts.index', $usuario->username);
    }
}
