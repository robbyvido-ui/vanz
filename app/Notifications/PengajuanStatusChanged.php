<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Pengajuan;

class PengajuanStatusChanged extends Notification
{
    use Queueable;

    protected $pengajuan;

    public function __construct(Pengajuan $pengajuan)
    {
        $this->pengajuan = $pengajuan;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Status Pengajuan Anda: ' . $this->pengajuan->status)
                    ->line('Pengajuan Anda berjudul "' . $this->pengajuan->judul . '" sekarang berstatus: ' . $this->pengajuan->status)
                    ->action('Lihat Pengajuan', url('/pengajuan/' . $this->pengajuan->id))
                    ->line('Terima kasih.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'pengajuan_id' => $this->pengajuan->id,
            'judul' => $this->pengajuan->judul,
            'status' => $this->pengajuan->status,
            'message' => 'Status pengajuan Anda berubah menjadi ' . $this->pengajuan->status,
        ];
    }
}
