<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ResetPasswordMail extends Mailable
{
    public string $name;
    public string $resetUrl;

    public function __construct(string $name, string $resetUrl)
    {
        $this->name = $name;
        $this->resetUrl = $resetUrl;
    }

    public function build()
    {
        $content = view('emails.reset-password-content', [
            'name' => $this->name,
            'resetUrl' => $this->resetUrl,
        ])->render();

        return $this->subject('Réinitialisation de votre mot de passe ' . config('app.name'))
            ->view('emails.reset-password-html', [
                'content' => $content,
            ]);
    }
}
