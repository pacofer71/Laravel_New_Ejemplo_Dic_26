<x-layouts::app.header :title="$title ?? null">
    <flux:main>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </div>
    </flux:main>
</x-layouts::app.header>
