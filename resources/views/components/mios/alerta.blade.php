<flux:callout icon="exclamation-triangle" variant="success" inline class="mt-4">
    <flux:callout.heading>Notificación</flux:callout.heading>
    <flux:callout.text>No se encontró ningun post a aún no ha creado ninguno.</flux:callout.text>

    <x-slot name="actions">
        <flux:button wire:click="limpiarFiltros()">Restablecer filtros</flux:button>
    </x-slot>
</flux:callout>