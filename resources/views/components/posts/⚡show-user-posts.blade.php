<?php

use App\Livewire\Forms\Post\UpdatePostForm;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use App\Models\Categoria;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;

new #[Layout('layouts.app1')] class extends Component {
    use WithPagination;
    use WithFileUploads;

    public UpdatePostForm $uform;
    public ?Post $post=null;
    public string $buscar = '';
    public string $campo = 'id';
    public string $orden = 'desc';

    #[Computed]
    public function posts()
    {
        return $posts = Post::query()
            ->select('posts.*', 'categorias.nombre as nombre', 'categorias.color as color')
            ->join('categorias', 'posts.categoria_id', 'categorias.id')
            ->where('posts.user_id', Auth::id())
            ->where(function ($q) {
                $q->where('titulo', 'like', "%{$this->buscar}%")
                    ->orWhere('contenido', 'like', "%{$this->buscar}%")
                    ->orwhere('estado', 'like', "%{$this->buscar}%")
                    ->orWhere('categorias.nombre', 'like', "%{$this->buscar}%");
            })
            ->orderBy($this->campo, $this->orden)
            ->paginate(5);
    }
    #[Computed]
    public function categorias()
    {
        return Categoria::select('nombre', 'id')->orderBy('nombre', 'asc')->get();
    }
    public function ordenar(string $campo)
    {
        $this->orden = $this->orden == 'asc' ? 'desc' : 'asc';
        $this->campo = $campo;
    }

    public function updatingBuscar()
    {
        $this->resetPage();
    }

    public function cambiarEstado(Post $post)
    {
        $this->authorize('update', $post);
        $estado = $post->estado == 'Publicado' ? 'Borrador' : 'Publicado';
        $post->update(['estado' => $estado]);
    }
    public function limpiarFiltros()
    {
        $this->buscar = '';
    }
    #[On('post-creado')]
    public function actualizarPosts()
    {
        unset($this->posts);
        $this->resetPage();
    }
    //---------------------- EDITAR
    public function editar(Post $post)
    {
        $this->authorize('update', $post);
        $this->uform->setPost($post);
        $this->modal('editar-post')->show();
    }

    public function cancelar()
    {
        $this->uform->fcerrar();
        $this->modal('editar-post')->close();
    }
    public function update()
    {
        $this->authorize('update', $this->uform->post);
        $this->uform->fupdate();
        $this->cancelar();
        Flux::toast(variant: 'success', text: 'Post editado correctamente.');
    }
    //-------------------- BORRAR
    public function borrar1(Post $post){
        $this->authorize('delete', $post);
        $this->post=$post;
        $this->modal('borrar-post')->show();
    }
    public function borrar2(){
        $this->modal('borrar-post')->close();
        $imagen=$this->post->imagen;
        $this->post->delete();
        if(basename($imagen)!='default.jpg'){
            Storage::delete($imagen);
        }
        Flux::toast(variant: 'danger', text: 'Post eliminado correctamente.');

    }
    //------------- Cambiar estado
    
};
?>

<div class="p-1">
    {{-- Cabecera y botón --}}
    <div class="flex items-center gap-4">
        <flux:input type="search" wire:model.live="buscar" icon="magnifying-glass"
            placeholder="Buscar por título, contenido, estado o categoría..." clearable class="flex-1" />

        <livewire:posts.create-post />
    </div>

    @if (count($this->posts))
    {{-- Tabla --}}
    <flux:table :paginate="$this->posts" class="mt-2">
        <flux:table.columns>
            <flux:table.column>ID</flux:table.column>
            <flux:table.column class="cursor-pointer" wire:click="ordenar('titulo')">
                <flux:icon name="arrow-up-down" variant="mini" />Título
            </flux:table.column>
            <flux:table.column class="cursor-pointer" wire:click="ordenar('contenido')">
                <flux:icon name="arrow-up-down" variant="mini" />Contenido
            </flux:table.column>
            <flux:table.column>Imagen</flux:table.column>
            <flux:table.column class="cursor-pointer" wire:click="ordenar('nombre')">
                <flux:icon name="arrow-up-down" variant="mini" />Categoría
            </flux:table.column>
            <flux:table.column class="cursor-pointer" wire:click="ordenar('estado')">
                <flux:icon name="arrow-up-down" variant="mini" />
                Estado
            </flux:table.column>
            <flux:table.column align="end">Acciones</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->posts as $item)
            {{-- Publicación 1 --}}
            <flux:table.row>
                <flux:table.cell>{{ $item->id }}</flux:table.cell>

                <flux:table.cell>
                    <strong>{{ $item->titulo }}</strong>
                    <flux:text size="xs">
                        Creado: {{ $item->created_at->diffForHumans() }}
                    </flux:text>

                    <flux:text size="xs">
                        Actualizado: {{ $item->updated_at->diffForHumans() }}
                    </flux:text>
                </flux:table.cell>

                <flux:table.cell class="whitespace-normal wrap-break-word max-w-sm">
                    {{ $item->contenido }}
                </flux:table.cell>

                <flux:table.cell>
                    <img src="{{ Storage::url($item->imagen) }}" class="w-20 h-16 object-cover rounded-lg"
                        alt="Imagen del post">
                </flux:table.cell>

                <flux:table.cell>
                    <flux:badge style="background-color:{{ $item->categoria->color }}; color:white;">
                        {{ $item->nombre }}
                    </flux:badge>
                </flux:table.cell>

                <flux:table.cell>
                    <flux:badge color="{{ $item->estado == 'Publicado' ? 'green' : 'red' }}"
                        wire:click="cambiarEstado({{ $item }})" class="cursor-pointer">
                        {{ $item->estado }}
                    </flux:badge>
                </flux:table.cell>

                <flux:table.cell>
                    <div class="flex justify-end gap-2">
                        <flux:button size="sm" variant="ghost" icon="pencil" wire:click="editar({{$item}})" />
                        <flux:button size="sm" variant="ghost" color="danger" icon="trash" wire:click="borrar1({{$item}})" />
                    </div>
                </flux:table.cell>
            </flux:table.row>
            @endforeach

            {{-- Publicación 2 --}}

        </flux:table.rows>
    </flux:table>
    @else
    <x-mios.alerta />
    @endif
    <!-- ----------------------------------- MODAL FORMULARIO UPDATE POST --------------------------------------------->
    @if($this->uform->post)

    <flux:modal name="editar-post" class="w-full md:max-w-2xl">
        <form wire:submit="update" class="space-y-6">
            <flux:heading size="lg">Editar post</flux:heading>

            <flux:input wire:model="uform.titulo" label="Título" placeholder="Título..." />

            <flux:textarea wire:model="uform.contenido" label="Contenido" rows="5" placeholder="Contenido del post..." />

            <flux:select wire:model="uform.categoria_id" label="Categoría" placeholder="Elige una categoría...">
                <flux:select.option value="-1">Selecciona una categoria:</flux:select.option>

                @foreach ($this->categorias as $categoria)
                <flux:select.option value="{{ $categoria->id }}">{{ $categoria->nombre }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:radio.group wire:model="uform.estado" label="Estado">
                <flux:radio value="Publicado" label="Publicado" />
                <flux:radio value="Borrador" label="Borrador" />
            </flux:radio.group>

            {{-- Imagen --}}
            <flux:field>
                <flux:label>Imagen</flux:label>

                <div x-data class="relative w-full h-72 rounded-lg overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                    @if ($this->uform->imagen)
                    <img src="{{$uform->imagen->temporaryUrl()}}" class="object-cover w-full h-full" />
                    @else
                    <div class="flex flex-col items-center justify-center h-full gap-2 text-zinc-400">
                        <img src="{{Storage::url($this->uform->post->imagen)}}" class="object-cover w-full h-full" />

                    </div>
                    @endif

                    <input type="file" x-ref="fichero" wire:model="uform.imagen" accept="image/*" class="hidden" />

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
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost" wire:click="cancelar">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Enviar</flux:button>
            </div>
        </form>
    </flux:modal>
    @endif
    <!-- FIN FORMULARIO MODAL EDITAR-->
    <!-- Modal para confirmar borrar -->
    @if($this->post)
    <flux:modal name="borrar-post" class="min-w-88">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">
                    ¿Eliminar publicación?
                </flux:heading>

                <flux:text class="mt-2">
                    Vas a eliminar la publicación
                    <strong class="inline-block max-w-full truncate align-bottom">{{ $this->post->titulo }}</strong>.
                    Esta acción no se puede deshacer.
                </flux:text>
            </div>

            <div class="flex gap-2">
                <flux:spacer />

                <flux:modal.close>
                    <flux:button variant="ghost">
                        Cancelar
                    </flux:button>
                </flux:modal.close>

                <flux:button
                    variant="danger"
                    wire:click="borrar2">
                    Sí, eliminar
                </flux:button>
            </div>
        </div>
    </flux:modal>
    @endif
</div>