<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use Illuminate\Support\Facades\Cache;

class GlobalProgressSync extends Component
{
    public $lastCheck = null;
    public $progressData = [];

    public function mount()
    {
        $this->lastCheck = now()->timestamp;
        $this->loadProgressData();
    }

    public function loadProgressData()
    {
        // Charger les dernières modifications de progression depuis le cache
        // Le cache est mis à jour quand une progression change
        $allUpdates = Cache::get('progress_updates', []);
        
        // Filtrer seulement les mises à jour plus récentes que le dernier check
        $newUpdates = array_filter($allUpdates, function($update) {
            return isset($update['timestamp']) && $update['timestamp'] > $this->lastCheck;
        });
        
        if (!empty($newUpdates)) {
            $this->progressData = array_values($newUpdates);
            $this->lastCheck = now()->timestamp;
            
            // Déclencher les événements pour chaque mise à jour
            foreach ($this->progressData as $update) {
                $this->dispatch('progress-updated', $update);
            }
        } else {
            $this->progressData = [];
        }
    }

    public function render()
    {
        // Poll toutes les 5 secondes pour détecter les changements
        return view('livewire.global-progress-sync');
    }
}
