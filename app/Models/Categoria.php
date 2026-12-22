<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Post;

#[Fillable(['nombre', 'color'])]
class Categoria extends Model
{
    //Tenemos que poner las relaciones, hay una relacion 1:n con posts
    public function posts(): HasMany{
        return $this->hasMany(Post::class);
    }
}
