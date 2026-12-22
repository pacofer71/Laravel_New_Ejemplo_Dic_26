<?php

namespace App\Livewire\Forms\Post;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CreatePostForm extends Form
{
    #[Validate(['required', 'string', 'min:3', 'max:60'])]
    public string $titulo="";

    #[Validate(['required', 'string', 'min:15', 'max:250'])]
    public string $contenido="";

    #[Validate(['required', 'in:Publicado,Borrador'])]
    public string $estado="";

    #[Validate(['required', 'exists:categorias,id'])]
    public int $categoria_id=-1;

    #[Validate(['nullable', 'image', 'max:2048'])]
    public ?TemporaryUploadedFile $imagen=null;

    public function fstore(){
        $datos=$this->validate();
        $datos['imagen']=$this->imagen?->store('imagenes') ?? '/imagenes/default.jpg';
        $datos['user_id']=Auth::id();
        Post::create($datos);
    }
    public function resetForm(){
        $this->resetValidation();
        $this->reset();
    }
}

