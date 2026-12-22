<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class TagihanBulanDepanNotification extends Notification
{
    use Queueable;

    protected $bulan;
    protected $harga;

    public function __construct($bulan, $harga)
    {
        $this->bulan = $bulan;
        $this->harga = $harga;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $bulanIndo = Carbon::parse($this->bulan)->translatedFormat('F Y');
        
        return (new MailMessage)
            ->subject('Pengingat Tagihan Kost - ' . $bulanIndo)
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Ini adalah pengingat untuk tagihan kost Anda bulan depan.')
            ->line('Bulan: ' . $bulanIndo)
            ->line('Total Tagihan: Rp ' . number_format($this->harga, 0, ',', '.'))
            ->action('Lihat Tagihan', url('/dashboard'))
            ->line('Silakan lakukan pembayaran sebelum tanggal 1 ' . $bulanIndo . '.')
            ->line('Terima kasih!');
    }
}

