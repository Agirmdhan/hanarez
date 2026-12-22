<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public string $token;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $token)
    {
        $this->token = $token;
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
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Reset Kata Sandi - Kost Faiz')
            ->greeting('Halo!')
            ->line('# Reset Kata Sandi')
            ->line('Kami menerima permintaan untuk membuat kata sandi baru akunmu. Klik tombol di bawah. Tautan berlaku 1 jam dan hanya bisa dipakai sekali.')
            ->action('Buat Kata Sandi Baru', $url)
            ->line('Tidak merasa meminta? Abaikan email ini, kata sandimu tidak berubah.')
            ->salutation('Salam, Kost Faiz');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
