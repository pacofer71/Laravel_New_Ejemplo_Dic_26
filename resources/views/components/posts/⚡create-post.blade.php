<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Livewire\Forms\Post\CreatePostForm;
use App\Models\Categoria;
use Livewire\Attributes\Computed;
use Flux\Flux;

new class extends Component {
    use withFileUploads;
    public CreatePostForm $cform;

    #[Computed]
    public function categorias()
    {
        return Categoria::select('nombre', 'id')->orderBy('nombre', 'asc')->get();
    }

    public function abrir()
    {
        $this->modal('crear-post')->show();
    }
    public function store()
    {
        $this->cform->fstore();
        $this->cancelar();
        $this->dispatch('post-creado')->to('posts.show-user-posts');
        //$this->dispatch('mensaje', 'Post creado correctamente.');
        Flux::toast(variant: 'success', text: 'Post creado correctamente.');
    }
    public function limpiar()
    {
        $this->cform->resetForm();
    }
    public function cancelar()
    {
        $this->cform->resetForm();
        $this->modal('crear-post')->close();
    }
};
?>

<div>
    <flux:button variant="primary" icon="plus" wire:click="abrir">
        Crear post
    </flux:button>
    <!-- MODAL CREAR -->
    <flux:modal name="crear-post" class="w-full md:max-w-2xl">
        <form wire:submit="store" class="space-y-6">
            <flux:heading size="lg">Nuevo post</flux:heading>

            <flux:input wire:model="cform.titulo" label="Título" placeholder="Título..." />

            <flux:textarea wire:model="cform.contenido" label="Contenido" rows="5" placeholder="Contenido del post..." />

            <flux:select wire:model="cform.categoria_id" label="Categoría" placeholder="Elige una categoría...">
                <flux:select.option value="-1">Selecciona una categoria:</flux:select.option>

                @foreach ($this->categorias as $categoria)
                <flux:select.option value="{{ $categoria->id }}">{{ $categoria->nombre }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:radio.group wire:model="cform.estado" label="Estado">
                <flux:radio value="Publicado" label="Publicado" />
                <flux:radio value="Borrador" label="Borrador" />
            </flux:radio.group>

            {{-- Imagen --}}
            <flux:field>
                <flux:label>Imagen</flux:label>

                <div x-data class="relative w-full h-72 rounded-lg overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                    @if ($this->cform->imagen)
                    <img src="{{$cform->imagen->temporaryUrl()}}" class="object-cover w-full h-full" />
                    @else
                    <div class="flex flex-col items-center justify-center h-full gap-2 text-zinc-400">
                        <flux:icon.photo class="size-12" />
                        <flux:text>Sin imagen</flux:text>
                    </div>
                    @endif

                    <input type="file" x-ref="fichero" wire:model="cform.imagen" accept="image/*" class="hidden" />

                    <flux:button size="sm" icon="arrow-up-tray" class="absolute! bottom-2 right-2"
                        @click="$refs.fichero.click()">
                        Subir
                    </flux:button>

                    {{-- Capa mientras se sube --}}
                    <div wire:loading.flex wire:target="imagen"
                        class="absolute inset-0 items-center justify-center bg-white/60 dark:bg-zinc-900/60">
                        <flux:icon.arrow-path class="size-8 animate-spin" />
                    </div>
                </div>

                <flux:error name="imagen" />
            </flux:field>

            {{-- Botones --}}
            <div class="flex gap-2">
                <flux:button variant="ghost" icon="arrow-path" wire:click="limpiar">Reset</flux:button>
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost" wire:click="cancelar">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Enviar</flux:button>
            </div>
        </form>
    </flux:modal>
</div>