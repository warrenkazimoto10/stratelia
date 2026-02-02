<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;
use App\Services\ReportingService;
use App\Mail\ReportingReminderMail;
use Carbon\Carbon;

class ReportingReminder extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;
    protected $pendingReportings;
    protected $reportingService;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, array $pendingReportings)
    {
        $this->user = $user;
        $this->pendingReportings = $pendingReportings;
        $this->reportingService = app(ReportingService::class);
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
    public function toMail(object $notifiable)
    {
        $currentSemaine = $this->reportingService->getCurrentSemaine();
        $semaineStart = Carbon::parse($currentSemaine['semaine_start'])->format('d/m/Y');
        $semaineEnd = Carbon::parse($currentSemaine['semaine_end'])->format('d/m/Y');
        $deadline = Carbon::parse($currentSemaine['semaine_end'])->endOfDay()->format('d/m/Y à H:i');
        $createUrl = url('/reportings/create');

        return new ReportingReminderMail(
            $notifiable->name,
            $semaineStart,
            $semaineEnd,
            $deadline,
            $this->pendingReportings,
            $createUrl
        );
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
            'pending_reportings' => $this->pendingReportings,
            'type' => 'reporting_reminder'
        ];
    }
}
