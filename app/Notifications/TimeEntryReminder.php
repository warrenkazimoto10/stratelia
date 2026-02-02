<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;
use Carbon\Carbon;

class TimeEntryReminder extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;
    protected $missingDate;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, Carbon $missingDate)
    {
        $this->user = $user;
        $this->missingDate = $missingDate;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $dateFormatted = $this->missingDate->format('d/m/Y');
        
        return (new MailMessage)
            ->subject('⏰ Rappel : Feuille de temps à compléter')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Vous n\'avez pas encore rempli votre feuille de temps pour le ' . $dateFormatted . '.')
            ->line('N\'oubliez pas de renseigner vos activités quotidiennes pour rester à jour.')
            ->action('Remplir ma feuille de temps', url('/time-entries/create?date=' . $this->missingDate->format('Y-m-d')))
            ->line('Merci de votre attention.')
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
            'user_id' => $notifiable->id,
            'missing_date' => $this->missingDate->format('Y-m-d'),
            'type' => 'time_entry_reminder'
        ];
    }
}
