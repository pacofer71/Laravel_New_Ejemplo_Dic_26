<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['titulo', 'contenido', 'estado', 'imagen', 'categoria_id', 'user_id'])]
class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostsFactory> */
    use HasFactory;

    //ponemos las relaciones en este caso una relacion 1:n con categorias
    public function categoria(): BelongsTo{
        return $this->belongsTo(Categoria::class);
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
