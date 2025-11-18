<x-filament-panels::page>
    <div>
        <h2>Debug Info:</h2>
        <p>Form exists: {{ $this->form ? 'Yes' : 'No' }}</p>
        <p>Data: {{ json_encode($this->data) }}</p>
    </div>

    <form wire:submit="create">
        {{ $this->form }}
    </form>

    <script>
        console.log('Page loaded');
        console.log('Livewire component:', @this);
    </script>
</x-filament-panels::page>
