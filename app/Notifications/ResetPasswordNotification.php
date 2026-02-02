<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use App\Mail\ResetPasswordMail;

/**
 * Notification de réinitialisation du mot de passe.
 * Envoi synchrone (sans queue) pour que l'email parte immédiatement.
 */
class ResetPasswordNotification extends BaseResetPassword
{

    /**
     * Construire l'email de réinitialisation.
     */
    public function toMail($notifiable)
    {
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new ResetPasswordMail(
            $notifiable->name ?? '',
            $resetUrl
        ))->to($notifiable->getEmailForPasswordReset());
    }
}
