<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ObjectifSpecifique;

class ObjectifSpecifiqueAssigned extends Notification implements ShouldQueue
{
    use Queueable;

    protected $osp;

    /**
     * Create a new notification instance.
     */
    public function __construct(ObjectifSpecifique $osp)
    {
        $this->osp = $osp;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvel objectif spécifique assigné')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Un nouvel objectif spécifique vous a été assigné :')
            ->line('Code : ' . $this->osp->code_complet)
            ->line('Libellé : ' . $this->osp->libelle)
            ->line('Objectif Stratégique parent : ' . $this->osp->objectifStrategique->libelle)
            ->line('Date d\'échéance : ' . ($this->osp->date_echeance ? $this->osp->date_echeance->format('d/m/Y') : 'Non définie'))
            ->action('Voir l\'objectif spécifique', url('/objectifs-specifiques/' . $this->osp->id))
            ->line('Merci de mettre à jour le taux d\'avancement régulièrement.')
            ->salutation('Cordialement,');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'osp_id' => $this->osp->id,
            'code' => $this->osp->code_complet,
            'libelle' => $this->osp->libelle,
            'os_parent' => $this->osp->objectifStrategique->libelle,
            'date_echeance' => $this->osp->date_echeance,
            'type' => 'assigned'
        ];
    }
}
