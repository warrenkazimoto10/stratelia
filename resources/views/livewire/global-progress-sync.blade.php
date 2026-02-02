<div wire:poll.5s="loadProgressData" style="display: none;" x-data="{ 
    init() {
        // Écouter les événements Livewire dispatchés par le composant
        Livewire.on('progress-updated', (data) => {
            // Déclencher aussi l'événement DOM pour compatibilité
            window.dispatchEvent(new CustomEvent('progress-updated', { detail: data }));
        });
    }
}">
</div>

<script>
    document.addEventListener('livewire:init', () => {
        // Le composant dispatch automatiquement les événements via $this->dispatch()
        // qui sont déjà écoutés par le script global dans app.blade.php
    });
</script>
