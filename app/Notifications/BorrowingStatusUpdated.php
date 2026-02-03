<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BorrowingStatusUpdated extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public \App\Models\Borrowing $borrowing, public string $statusType)
    {
        // statusType: approved, rejected, returned, overdue
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $asset = $this->borrowing->asset->name;
        $code = $this->borrowing->asset->asset_code;

        $message = match ($this->statusType) {
            'approved' => "Your borrowing request for {$asset} ({$code}) has been APPROVED.",
            'rejected' => "Your borrowing request for {$asset} ({$code}) was REJECTED.",
            'returned' => "Return of {$asset} ({$code}) has been CONFIRMED.",
            'overdue' => "Action Required: The asset {$asset} ({$code}) is OVERDUE.",
            default => "Update on your borrowing request for {$asset}."
        };

        return [
            'title' => 'Borrowing Update',
            'message' => $message,
            'url' => route('borrowings.index'),
            'type' => 'borrowing_' . $this->statusType,
        ];
    }
}
