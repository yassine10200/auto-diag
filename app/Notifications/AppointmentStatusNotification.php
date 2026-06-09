<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Notify users when appointment status changes.
 */
class AppointmentStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Appointment $appointment,
        public string $message
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'status' => $this->appointment->status,
            'message' => $this->message,
            'vehicle' => $this->appointment->vehicle?->displayName(),
            'preferred_date' => $this->appointment->preferred_date?->format('Y-m-d'),
        ];
    }
}
