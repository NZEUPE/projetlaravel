<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\User;
use App\Notifications\PaymentConfirmedNotification;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['booking.customer', 'booking.room'])
            ->latest()
            ->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['booking.customer', 'booking.room']);

        return view('invoices.show', compact('invoice'));
    }

    public function pay(Request $request, Invoice $invoice)
    {
        $request->validate([
            'payment_method' => ['required', 'in:cash,card,transfer,mobile'],
        ]);

        if ($invoice->isPaid()) {
            return back()->with('error', 'Cette facture est déjà payée.');
        }

        $invoice->update([
            'status'         => 'paid',
            'payment_method' => $request->payment_method,
            'paid_at'        => now(),
        ]);

        // Notify admins
        User::where('role', 'admin')->each(function (User $user) use ($invoice): void {
            $user->notify(new PaymentConfirmedNotification($invoice));
        });

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Paiement confirmé avec succès.');
    }
}
