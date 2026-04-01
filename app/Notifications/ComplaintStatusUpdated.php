<?php

namespace App\Notifications;

use App\Models\Complaint;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ComplaintStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(public Complaint $complaint) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $type   = Complaint::TYPES[$this->complaint->complaint_type]
            ?? ucfirst(str_replace('_', ' ', $this->complaint->complaint_type));

        $status = Complaint::STATUSES[$this->complaint->status]
            ?? ucfirst(str_replace('_', ' ', $this->complaint->status));

        return (new MailMessage)
            ->subject("Your Complaint Has Been Updated — {$status}")
            ->greeting("Hello {$notifiable->name},")
            ->line('Your complaint status has been updated by the barangay.')
            ->line("**Complaint Type:** {$type}")
            ->line("**New Status:** {$status}")
            ->line($this->getStatusMessage())
            ->action('View Complaint', url("/complaints/{$this->complaint->id}"))
            ->salutation('Barangay Management System');
    }
public function toArray(object $notifiable): array
{
    $type   = Complaint::TYPES[$this->complaint->complaint_type]
        ?? ucfirst(str_replace('_', ' ', $this->complaint->complaint_type));

    $status = Complaint::STATUSES[$this->complaint->status]
        ?? ucfirst(str_replace('_', ' ', $this->complaint->status));

    return [
        'title'   => 'Complaint Status Updated',
        'body'    => "Your {$type} complaint is now marked as {$status}.",
        'message' => "Your {$type} complaint is now marked as {$status}.", // alias
        'url'     => "/complaints/{$this->complaint->id}",
    ];
}

    private function getStatusMessage(): string
    {
        return match ($this->complaint->status) {
            'under_review' => 'The barangay is now reviewing your complaint. You will be notified of further updates.',
            'resolved'     => 'Your complaint has been resolved. Thank you for bringing this to our attention.',
            'dismissed'    => 'Your complaint has been dismissed. Please visit the barangay hall for more information.',
            default        => 'Please check the resident portal for more details.',
        };
    }
}