<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotifikasiKenaikan extends Notification
{
    use Queueable;
    protected $pesan;

    /**
     * Create a new notification instance.
     */
    public function __construct($pesan)
    {
        $this->pesan = $pesan;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail', 'broadcast']; 
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->pesan,
            'url' => url('/dashboard'), 
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
        ->subject('Pemberitahuan Kenaikan Pangkat/Gaji')
        ->line($this->pesan)
        ->action('Lihat Detail', url('/dashboard'))
        ->line('Terima kasih atas dedikasi Anda dalam bekerja.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toBroadcast(object $notifiable): array
    {
        return [
            'message' => $this->pesan,
            'url' => url('/dashboard'),
        ];
    }
}
