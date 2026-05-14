<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'post_id', 'comentario'])]
class Comentario extends Model
{
    //
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
