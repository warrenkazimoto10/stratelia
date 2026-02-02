<?php

namespace App\Mail;

use App\Models\Pilier;
use App\Models\ObjectifStrategique;
use App\Models\ObjectifSpecifique;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProgressionUpdatedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public string $elementType;
    public mixed $element;
    public float $oldValue;
    public float $newValue;
    public ?User $recipient;

    /**
     * Crée un email d'information sur la mise à jour de progression.
     *
     * @param  string  $elementType  pilier|objectif_strategique|objectif_specifique
     * @param  mixed   $element      Instance du modèle concerné
     * @param  float   $oldValue     Ancienne valeur de progression
     * @param  float   $newValue     Nouvelle valeur de progression
     * @param  User|null $recipient  Utilisateur destinataire (pour personnaliser le texte)
     */
    public function __construct(string $elementType, $element, float $oldValue, float $newValue, ?User $recipient = null)
    {
        $this->elementType = $elementType;
        $this->element     = $element;
        $this->oldValue    = $oldValue;
        $this->newValue    = $newValue;
        $this->recipient   = $recipient;
    }

    /**
     * Construire le message.
     */
    public function build()
    {
        $subject = $this->getEmailSubject();
        
        $name = $this->recipient?->name ?? 'Bonjour';
        $content = view('emails.progression-updated-content', [
            'elementType' => $this->elementType,
            'element'     => $this->element,
            'oldValue'    => $this->oldValue,
            'newValue'    => $this->newValue,
            'name'        => $name,
        ])->render();

        return $this->subject($subject)
            ->view('emails.progression-updated-html', [
                'content' => $content,
            ]);
    }

    /**
     * Génère un sujet lisible selon le type d'élément.
     */
    protected function getEmailSubject(): string
    {
        $label = match ($this->elementType) {
            'pilier' => 'Pilier stratégique',
            'objectif_strategique' => 'Objectif stratégique',
            'objectif_specifique' => 'Objectif spécifique',
            default => 'Élément',
        };

        $code = '';
        if ($this->element instanceof ObjectifSpecifique && method_exists($this->element, 'getCodeCompletAttribute')) {
            $code = $this->element->code_complet ?? $this->element->code ?? '';
        } elseif ($this->element instanceof ObjectifStrategique) {
            $code = $this->element->code_complet ?? $this->element->code ?? '';
        } elseif ($this->element instanceof Pilier) {
            $code = $this->element->code ?? '';
        }

        $codePart = $code ? " {$code}" : '';

        return "{$label}{$codePart} - progression mise à jour";
    }
}

