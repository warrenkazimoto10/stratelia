<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ReportingReminderMail extends Mailable
{
    public string $name;
    public string $semaineStart;
    public string $semaineEnd;
    public string $deadline;
    public array $pendingReportings;
    public string $createUrl;

    public function __construct(
        string $name,
        string $semaineStart,
        string $semaineEnd,
        string $deadline,
        array $pendingReportings,
        string $createUrl
    ) {
        $this->name = $name;
        $this->semaineStart = $semaineStart;
        $this->semaineEnd = $semaineEnd;
        $this->deadline = $deadline;
        $this->pendingReportings = $pendingReportings;
        $this->createUrl = $createUrl;
    }

    public function build()
    {
        $content = view('emails.reporting-reminder-content', [
            'name' => $this->name,
            'semaineStart' => $this->semaineStart,
            'semaineEnd' => $this->semaineEnd,
            'deadline' => $this->deadline,
            'pendingReportings' => $this->pendingReportings,
            'createUrl' => $this->createUrl,
        ])->render();

        return $this->subject('📋 Rappel : Reporting hebdomadaire à compléter')
            ->view('emails.reporting-reminder-html', [
                'content' => $content,
            ]);
    }
}
