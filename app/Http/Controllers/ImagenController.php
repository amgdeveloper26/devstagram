<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Laravel\Facades\Image;

class ImagenController extends Controller
{
    //
    public function store(Request $request)
    {
        $imagen = $request->file('file');

        // Generar Id único
        $nombreImagen = Str::uuid() . "." . $imagen->extension();

        // Usar Intervention Image
        $manager = ImageManager::usingDriver(Driver::class);
        $imagenServidor = $manager->decode($imagen);
        $imagenServidor->cover(1000, 1000);

        // Subir imagen al servidor
        $imagenPath = public_path('uploads') . '/' . $nombreImagen;
        $imagenServidor->save($imagenPath);

        return response()->json([
            'imagen' => $nombreImagen
        ]);
    }
}
