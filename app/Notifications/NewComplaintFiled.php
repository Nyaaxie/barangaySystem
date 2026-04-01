<?php

namespace App\Notifications;

use App\Models\Complaint;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Notifications\Actions\Action as FilamentAction;

class NewComplaintFiled extends Notification
{
    use Queueable;

    public function __construct(public Complaint $complaint) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $type = Complaint::TYPES[$this->complaint->complaint_type]
            ?? ucfirst(str_replace('_', ' ', $this->complaint->complaint_type));

        return (new MailMessage)
            ->subject("New Complaint Filed — {$type}")
            ->greeting('Hello Admin,')
            ->line('A new complaint has been submitted by a resident.')
            ->line("**Complainant:** {$this->complaint->name}")
            ->line("**Type:** {$type}")
            ->line("**Address/Location:** {$this->complaint->address}")
            ->line("**Description:** {$this->complaint->description}")
            ->action('Review Complaint', url("/admin/complaints/{$this->complaint->id}/edit"))
            ->line('Please log in to the admin panel to review and respond.')
            ->salutation('Barangay Management System');
    }

    public function toArray(object $notifiable): array
    {
        $type = Complaint::TYPES[$this->complaint->complaint_type]
            ?? ucfirst(str_replace('_', ' ', $this->complaint->complaint_type));

        return FilamentNotification::make()
            ->title('New Complaint Filed')
            ->body("{$this->complaint->name} filed a **{$type}** complaint.")
            ->icon('heroicon-o-exclamation-triangle')
            ->iconColor('warning')
            ->actions([
                FilamentAction::make('view')
                    ->button()
                    ->url("/admin/complaints/{$this->complaint->id}/edit"),
            ])
            ->getDatabaseMessage();
    }
}