<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBookingNotification extends Notification
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'booking_id'   => $this->booking->id,
            'customer'     => $this->booking->customer->name,
            'room'         => $this->booking->room->name,
            'check_in'     => $this->booking->check_in_date->format('d/m/Y'),
            'check_out'    => $this->booking->check_out_date->format('d/m/Y'),
            'total_price'  => $this->booking->total_price,
            'message'      => "Nouvelle réservation : {$this->booking->customer->name} — Chambre {$this->booking->room->name}",
        ];
    }
}
