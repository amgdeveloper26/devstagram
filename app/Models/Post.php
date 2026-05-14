<?php

namespace App\Models;

use App\Models\Like;
use App\Models\User;
use App\Models\Comentario;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['titulo', 'descripcion', 'imagen', 'user_id'])]
class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    // Relación con User (belongsTo)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con Comentarios (hasMany)
    public function comentarios()
    {
        return $this->hasMany(Comentario::class)->latest();
    }

    // Relación con Likes (hasMany)
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // Revisar si en la tabla de Likes ya existe el usuario para no repetir Likes
    public function checkLike(User $user)
    {
        return $this->likes->contains('user_id', $user->id);

    }
}
