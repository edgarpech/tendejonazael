<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Correo con el enlace para restablecer la contraseña.
 */
class ResetPasswordNotification extends Notification
{
    public function __construct(public string $token)
    {
    }

    /**
     * Canales de envío.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Construye el correo.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Restablece tu contraseña - Tendejón Azael')
            ->view('emails.reset-password', [
                'user' => $notifiable,
                'url' => $this->resetUrl($notifiable),
                'minutes' => config('auth.passwords.users.expire'),
            ]);
    }

    /**
     * Arma el enlace a partir de APP_URL y no del dominio de la petición,
     * para que nadie pueda alterar el destino falsificando la cabecera Host.
     */
    public function resetUrl(object $notifiable): string
    {
        return rtrim(config('app.url'), '/') . route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false);
    }
}
