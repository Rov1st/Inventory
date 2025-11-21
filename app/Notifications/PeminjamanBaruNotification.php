<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushMessage;
use NotificationChannels\WebPush\WebPushChannel;

class PeminjamanBaruNotification extends Notification
{
    use Queueable;

    protected $peminjaman;

    public function __construct($peminjaman)
    {
        $this->peminjaman = $peminjaman;
    }

    public function via($notifiable)
    {
        return [WebPushChannel::class];
    }

    public function toWebPush($notifiable, $notification)
    {
        return (new WebPushMessage)
            ->title('Peminjaman Baru!')
            ->icon('/logo.png')
            ->body($this->peminjaman['nama_peminjam'] . ' meminjam ' . $this->peminjaman['total_barang'] . ' barang')
            ->action('Lihat Detail', 'view_peminjaman')
            ->data(['url' => '/status']);
    }
}
