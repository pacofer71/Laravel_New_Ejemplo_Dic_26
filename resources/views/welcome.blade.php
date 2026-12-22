<x-layouts::app :title="__('Dashboard')">
    <!-- Contenedor de publicaciones -->
    <div class="max-w-2xl mx-auto space-y-8">

        <!-- Card de publicación -->
        @foreach ($posts as $item)
            <flux:card class="overflow-hidden">

                {{-- Cabecera --}}
                <div class="flex items-center justify-between">

                    <div class="flex items-center gap-3">

                        <flux:avatar name="{{$item->user->name}}" color="auto" circle />

                        <div>
                            <flux:heading size="sm">
                                {{$item->user->name}}
                            </flux:heading>

                            <flux:text size="xs" class="text-zinc-500 italic">
                                {{$item->user->email}}
                            </flux:text>
                        </div>

                    </div>

                    <flux:badge class="!text-white" style="background-color: {{$item->categoria->color}}">
                        {{$item->categoria->nombre}}
                    </flux:badge>

                </div>

                {{-- Imagen --}}
                <img src="{{Storage::url($item->imagen)}}" alt="Desarrollo web"
                    class="w-full h-80 object-cover rounded-xl mt-4">

                {{-- Contenido --}}
                <div class="mt-4 space-y-3">

                    <flux:heading size="xl">
                        {{$item->titulo}}
                    </flux:heading>

                    <flux:text>
                        {{$item->contenido}}
                    </flux:text>

                </div>

                {{-- Fechas --}}
                <flux:separator class="my-4" />

                <div class="flex flex-wrap justify-between gap-2">

                    <flux:text size="xs" class="text-zinc-500">
                        <flux:icon name="calendar" class="inline size-3" />
                        Creado: {{$item->created_at->diffForHumans()}}
                    </flux:text>

                    <flux:text size="xs" class="text-zinc-500">
                        <flux:icon name="clock" class="inline size-3" />
                        Actualizado: Creado: {{$item->updated_at->diffForHumans()}}
                    </flux:text>

                </div>

            </flux:card>
        @endforeach
        <!-- Fin de publicación -->
    </div>
</x-layouts::app>
