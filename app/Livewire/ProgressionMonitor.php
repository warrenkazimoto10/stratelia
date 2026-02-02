<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use Illuminate\Support\Facades\Auth;

class ProgressionMonitor extends Component
{
    public $elementType;
    public $elementId;
    public $tauxAvancement = 0;
    public $updatedAt;

    protected $listeners = [
        'progress-updated' => 'refreshProgress',
        'validation-approved' => 'refreshProgress'
    ];

    public function mount($elementType, $elementId)
    {
        $this->elementType = $elementType;
        $this->elementId = $elementId;
        $this->loadProgress();
    }

    public function loadProgress()
    {
        $element = $this->getElement();
        
        if ($element) {
            if ($element instanceof Pilier) {
                $this->tauxAvancement = $element->getTauxAvancementAttribute();
            } elseif ($element instanceof ObjectifStrategique) {
                $this->tauxAvancement = $element->getCalculatedTauxAvancement();
            } elseif ($element instanceof ObjectifSpecifique) {
                $this->tauxAvancement = $element->taux_avancement;
            }
            
            $this->updatedAt = $element->updated_at?->timestamp;
        }
    }

    public function refreshProgress($data = null)
    {
        $this->loadProgress();
        $this->dispatch('progress-refreshed', [
            'element_type' => $this->elementType,
            'element_id' => $this->elementId,
            'taux_avancement' => $this->tauxAvancement
        ]);
    }

    private function getElement()
    {
        return match($this->elementType) {
            'pilier' => Pilier::find($this->elementId),
            'objectif_strategique' => ObjectifStrategique::find($this->elementId),
            'objectif_specifique' => ObjectifSpecifique::find($this->elementId),
            default => null
        };
    }

    public function render()
    {
        return view('livewire.progression-monitor');
    }
}
