<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AddInvoice extends Notification
{
    use Queueable;

    private $invoices_id;

    public function __construct($invoices_id)
    {
        $this->invoices_id = $invoices_id;
    }


    public function via($notifiable)
    {
        return ['mail'];
    }


    public function toMail($notifiable)
    {
        $url = url('http://127.0.0.1:8000/invoices/details/'.$this->invoices_id);
        return (new MailMessage)
                    ->greeting('مرحبا!')
                    ->line('مرحبا بك في موقع الفواتير الخاص بـ احمد عمرو')
                    ->action('عرض الفاتورة', $url)
                    ->line('شكرا لوقتك');
    }


    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
