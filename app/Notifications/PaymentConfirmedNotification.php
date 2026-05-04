<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentConfirmedNotification extends Notification
{
    use Queueable;

    public function __construct(public Invoice $invoice) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'invoice_id'     => $this->invoice->id,
            'invoice_number' => $this->invoice->invoice_number,
            'customer'       => $this->invoice->booking->customer->name,
            'amount'         => $this->invoice->total_amount,
            'message'        => "Paiement confirmé : Facture {$this->invoice->invoice_number} — {$this->invoice->booking->customer->name}",
        ];
    }
}
