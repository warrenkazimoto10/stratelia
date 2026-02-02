<?php

namespace App\Mail;

use App\Models\Validation;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;

class ValidationStatusMail extends Mailable
{
    public string $mode;
    public Validation $validation;
    public ?User $recipient;

    /**
     * @param string $mode 'request' | 'approved' | 'rejected' | 'expired'
     */
    public function __construct(string $mode, Validation $validation, ?User $recipient = null)
    {
        $this->mode = $mode;
        $this->validation = $validation;
        $this->recipient = $recipient;
    }

    public function build()
    {
        try {
            // Vérifier que l'élément existe toujours
            $element = $this->validation->getElement();
            if (!$element) {
                Log::warning('ValidationStatusMail: Élément non trouvé pour la validation', [
                    'validation_id' => $this->validation->id,
                    'element_type' => $this->validation->element_type,
                    'element_id' => $this->validation->element_id,
                    'mode' => $this->mode,
                ]);
                // On continue quand même l'envoi, la vue gère le cas null
            }

            $logoUrl = 'https://mayeliaparticipations.com//wp-content/uploads/2025/08/LOGO-MAYELIA-PARTICIPATIONS.png';
            
            // Préparer le contenu HTML
            $element = $this->validation->getElement();
            $code = '';
            $libelle = '';
            
            if ($element) {
                $code = method_exists($element, 'getCodeCompletAttribute')
                    ? ($element->code_complet ?? $element->code ?? '')
                    : ($element->code ?? '');
                $libelle = $element->libelle ?? '';
            } else {
                $code = 'N/A';
                $libelle = 'Élément non trouvé';
            }
            
            $modeConfig = [
                'mode' => $this->mode,
                'validation' => $this->validation,
                'icon' => match($this->mode) {
                    'request' => '🔔',
                    'approved' => '✅',
                    'rejected' => '❌',
                    'expired' => '⏰',
                    default => '📋'
                },
                'color' => match($this->mode) {
                    'request' => '#00AE9E',
                    'approved' => '#28A745',
                    'rejected' => '#DC3545',
                    'expired' => '#6C757D',
                    default => '#00AE9E'
                },
                'bgColor' => match($this->mode) {
                    'request' => '#E0F7F5',
                    'approved' => '#D4EDDA',
                    'rejected' => '#F8D7DA',
                    'expired' => '#E9ECEF',
                    default => '#E0F7F5'
                },
                'title' => match($this->mode) {
                    'request' => 'Nouvelle demande de validation',
                    'approved' => 'Validation approuvée',
                    'rejected' => 'Validation refusée',
                    'expired' => 'Validation expirée',
                    default => 'Mise à jour de validation'
                },
                'badge' => match($this->mode) {
                    'request' => 'En attente',
                    'approved' => 'Approuvé',
                    'rejected' => 'Refusé',
                    'expired' => 'Expiré',
                    default => 'Mise à jour'
                },
                'badgeColor' => match($this->mode) {
                    'request' => '#FFC107',
                    'approved' => '#28A745',
                    'rejected' => '#DC3545',
                    'expired' => '#6C757D',
                    default => '#00AE9E'
                }
            ];
            
            $name = $this->recipient?->name ?? 'Bonjour';
            $content = view('emails.validation-status-content', compact('modeConfig', 'code', 'libelle', 'name', 'element'))->render();

            return $this
                ->subject($this->getEmailSubject())
                ->view('emails.validation-status-html', [
                    'logoUrl' => $logoUrl,
                    'content' => $content,
                    'modeConfig' => $modeConfig,
                ]);
        } catch (\Exception $e) {
            Log::error('ValidationStatusMail: Erreur lors de la construction de l\'email', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'validation_id' => $this->validation->id ?? null,
                'mode' => $this->mode,
            ]);
            throw $e;
        }
    }

    protected function getEmailSubject(): string
    {
        return match ($this->mode) {
            'request'  => 'Nouvelle demande de validation',
            'approved' => 'Votre demande de validation a été approuvée',
            'rejected' => 'Votre demande de validation a été refusée',
            'expired'  => 'Votre demande de validation a expiré',
            default    => 'Mise à jour d\'une validation',
        };
    }
}

