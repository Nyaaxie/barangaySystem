<?php

namespace App\Notifications;

use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CertificateStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(public Certificate $certificate) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toArray(object $notifiable): array
    {
        $status  = $this->certificate->status;
        $type    = match($this->certificate->certificate_type) {
            'barangay_clearance'         => 'Barangay Clearance',
            'certification_of_indigency' => 'Certificate of Indigency',
            'certification_of_residency' => 'Certificate of Residency',
            default                      => ucfirst($this->certificate->certificate_type),
        };

        $message = match($status) {
            'approved' => "Your {$type} request has been approved.",
            'rejected' => "Your {$type} request has been rejected.",
            'released' => "Your {$type} is ready for pickup at the barangay hall.",
            default    => "Your {$type} status has been updated to {$status}.",
        };

        return [
            'certificate_id' => $this->certificate->id,
            'type'           => $type,
            'status'         => $status,
            'message'        => $message,
        ];
    }

    public function toMail(object $notifiable): MailMessage
{
    $status = $this->certificate->status;
    $type   = match($this->certificate->certificate_type) {
        'barangay_clearance'         => 'Barangay Clearance',
        'certification_of_indigency' => 'Certificate of Indigency',
        'certification_of_residency' => 'Certificate of Residency',
        default                      => ucfirst($this->certificate->certificate_type),
    };

    $subject = match($status) {
        'approved' => "✅ Your {$type} has been Approved",
        'rejected' => "❌ Your {$type} has been Rejected",
        'released' => "📄 Your {$type} is Ready for Pickup",
        default    => "Update on your {$type} Request",
    };

    $message = match($status) {
        'approved' => "Good news! Your {$type} request has been approved by the barangay staff.",
        'rejected' => "Unfortunately, your {$type} request has been rejected. Please visit the barangay hall for more information.",
        'released' => "Your {$type} is now ready for pickup at the barangay hall. Please bring a valid ID.",
        default    => "Your {$type} status has been updated to: " . ucfirst($status),
    };

    return (new MailMessage)
        ->subject($subject)
        ->greeting("Hello, {$notifiable->name}!")
        ->line($message)
        ->line('Certificate Type: ' . $type)
        ->line('Status: ' . ucfirst($status))
        ->action('View Dashboard', url('/dashboard'))
        ->line('Thank you for using the Barangay Management System.')
        ->salutation('Warm regards, The Barangay Team');
}



}