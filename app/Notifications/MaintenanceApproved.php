<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MaintenanceApproved extends Notification
{
    use Queueable;

    public $maintenance;

    /**
     * Create a new notification instance.
     */
    public function __construct($maintenance)
    {
        $this->maintenance = $maintenance;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array
     */
    public function via($notifiable)
    {
        return ['database']; // Defaulting to database for now
    }

    /**
     * Get the mail representation of the notification.
     */
    /*
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }
    */

    /**
     * Get the array representation of the notification.
     *
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'title' => 'Maintenance Approved',
            'message' => 'Your maintenance task for ' . $this->maintenance->asset->name . ' has been approved.',
            'maintenance_id' => $this->maintenance->id,
            'link' => route('maintenances.show', $this->maintenance->id),
        ];
    }
}
