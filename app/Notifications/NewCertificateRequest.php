<?php

namespace App\Notifications;

use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Notifications\Actions\Action as FilamentAction;

class NewCertificateRequest extends Notification
{
    use Queueable;

    public function __construct(public Certificate $certificate) {}

    // ─── Channels ─────────────────────────────────────────────────────────────

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    // ─── Mail ─────────────────────────────────────────────────────────────────

    public function toMail(object $notifiable): MailMessage
    {
        $type     = $this->getReadableType();
        $resident = $this->certificate->resident;
        $name     = $resident?->full_name ?? 'Unknown Resident';
        $purpose  = $this->certificate->purpose;
        $url      = url("/admin/certificates/{$this->certificate->id}/edit");

        return (new MailMessage)
            ->subject("New Certificate Request — {$type}")
            ->greeting('Hello Admin,')
            ->line("A new certificate request has been submitted.")
            ->line("**Resident:** {$name}")
            ->line("**Certificate Type:** {$type}")
            ->line("**Purpose:** {$purpose}")
            ->action('Review Request', $url)
            ->line('Please log in to the admin panel to approve or reject this request.')
            ->salutation('Barangay Management System');
    }

    // ─── Database (Filament bell notification) ────────────────────────────────

    public function toArray(object $notifiable): array
    {
        $type     = $this->getReadableType();
        $resident = $this->certificate->resident;
        $name     = $resident?->full_name ?? 'Unknown';

        return FilamentNotification::make()
            ->title('New Certificate Request')
            ->body("{$name} requested a **{$type}**.")
            ->icon('heroicon-o-document-text')
            ->iconColor('success')
            ->actions([
                FilamentAction::make('view')
                    ->button()
                    ->url("/admin/certificates/{$this->certificate->id}/edit"),
            ])
            ->getDatabaseMessage();
    }

    // ─── Helper ───────────────────────────────────────────────────────────────

    private function getReadableType(): string
    {
        return Certificate::TYPES[$this->certificate->certificate_type]
            ?? ucfirst(str_replace('_', ' ', $this->certificate->certificate_type));
    }
}