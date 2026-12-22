<?php

namespace App\Livewire\Forms\Post;

use App\Models\Post;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;

class UpdatePostForm extends Form
{
    use AuthorizesRequests;

    public ?Post $post = null;

    #[Validate(['required', 'string', 'min:3', 'max:60'])]
    public string $titulo = "";

    #[Validate(['required', 'string', 'min:15', 'max:250'])]
    public string $contenido = "";

    #[Validate(['required', 'in:Publicado,Borrador'])]
    public string $estado = "";

    #[Validate(['required', 'exists:categorias,id'])]
    public int $categoria_id = -1;

    #[Validate(['nullable', 'image', 'max:2048'])]
    public ?TemporaryUploadedFile $imagen = null;

    public function setPost(Post $post)
    {
        $this->authorize('update', $post);
        $this->post = $post;
        $this->titulo = $post->titulo;
        $this->contenido = $post->contenido;
        $this->estado = $post->estado;
        $this->categoria_id = $post->categoria_id;
    }

    public function fupdate()
    {
        $this->authorize('update', $this->post);
        $datos = $this->validate();
        $imagenVieja = $this->post->imagen;

        if ($this->imagen) {
            $datos['imagen'] = $this->imagen->store('imagenes');
        }
        $this->post->update($datos);
        if (isset($datos['imagen']) && basename($imagenVieja) != 'default.jpg') {
            Storage::delete($imagenVieja);
        }
    }
    public function fcerrar()
    {
        $this->resetValidation();
        $this->reset();
    }
}
