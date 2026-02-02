<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ObjectifSpecifique;
use Carbon\Carbon;

class EcheanceApprochante extends Notification implements ShouldQueue
{
    use Queueable;

    protected $osp;
    protected $joursRestants;

    /**
     * Create a new notification instance.
     */
    public function __construct(ObjectifSpecifique $osp, int $joursRestants)
    {
        $this->osp = $osp;
        $this->joursRestants = $joursRestants;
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
        $message = (new MailMessage)
            ->subject('Échéance approchante - ' . $this->osp->code_complet)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('L\'échéance de l\'objectif spécifique suivant approche :')
            ->line('Code : ' . $this->osp->code_complet)
            ->line('Libellé : ' . $this->osp->libelle)
            ->line('Date d\'échéance : ' . ($this->osp->date_echeance ? $this->osp->date_echeance->format('d/m/Y') : 'Non définie'))
            ->line('Taux d\'avancement actuel : ' . $this->osp->taux_avancement . '%');

        if ($this->joursRestants > 0) {
            $message->line('Il reste ' . $this->joursRestants . ' jour(s) avant l\'échéance.');
        } else {
            $message->line('L\'échéance est dépassée de ' . abs($this->joursRestants) . ' jour(s).');
        }

        return $message
            ->action('Voir l\'objectif spécifique', url('/objectifs-specifiques/' . $this->osp->id))
            ->line('Merci de mettre à jour le taux d\'avancement rapidement.')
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
            'date_echeance' => $this->osp->date_echeance,
            'taux_avancement' => $this->osp->taux_avancement,
            'jours_restants' => $this->joursRestants,
            'type' => 'deadline_approaching'
        ];
    }
}
