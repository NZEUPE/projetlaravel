<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Room;
use App\Models\User;
use App\Notifications\NewBookingNotification;
use Carbon\Carbon;

class BookingController extends Controller
{
   public function index()
{
   $bookings = Booking::with(['customer', 'room'])->paginate(15);
    return view('bookings.index', compact('bookings'));
}

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $rooms     = Room::where('status', 'available')->orderBy('name')->get();

        return view('bookings.create', compact('customers', 'rooms'));
    }

    public function store(StoreBookingRequest $request)
    {
        $room = Room::findOrFail($request->room_id);

        // Check availability
        $conflict = Booking::where('room_id', $request->room_id)
            ->whereNotIn('status', ['cancelled', 'checked_out'])
            ->where('check_in_date', '<', $request->check_out_date)
            ->where('check_out_date', '>', $request->check_in_date)
            ->exists();

        if ($conflict) {
            return back()
                ->withInput()
                ->withErrors(['check_in_date' => 'Cette chambre n\'est pas disponible pour les dates sélectionnées.']);
        }

        $checkIn  = Carbon::parse($request->check_in_date);
        $checkOut = Carbon::parse($request->check_out_date);
        $nights   = $checkIn->diffInDays($checkOut);
        $total    = $nights * $room->price_per_night;

        $booking = Booking::create([
            'customer_id'    => $request->customer_id,
            'room_id'        => $request->room_id,
            'check_in_date'  => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'nights'         => $nights,
            'total_price'    => $total,
            'status'         => 'confirmed',
            'notes'          => $request->notes,
        ]);

        // Update room status
        $room->update(['status' => 'occupied']);

        // Auto-generate invoice (10% tax)
        $taxAmount   = round($total * 0.10, 2);
        $totalAmount = $total + $taxAmount;

        Invoice::create([
            'booking_id'     => $booking->id,
            'invoice_number' => 'INV-' . date('Y') . '-' . str_pad($booking->id, 6, '0', STR_PAD_LEFT),
            'amount'         => $total,
            'tax_amount'     => $taxAmount,
            'total_amount'   => $totalAmount,
            'status'         => 'unpaid',
        ]);

        // Notify all admins
        User::where('role', 'admin')->each(function (User $user) use ($booking): void {
            $user->notify(new NewBookingNotification($booking));
        });

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Réservation créée avec succès. Facture générée automatiquement.');
    }

    public function show(Booking $booking)
    {
        $booking->load(['customer', 'room', 'invoice']);

        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $customers = Customer::orderBy('name')->get();
        $rooms     = Room::orderBy('name')->get();

        return view('bookings.edit', compact('booking', 'customers', 'rooms'));
    }

    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        $oldStatus = $booking->status;

        $checkIn  = Carbon::parse($request->check_in_date);
        $checkOut = Carbon::parse($request->check_out_date);
        $nights   = $checkIn->diffInDays($checkOut);
        $room     = Room::findOrFail($request->room_id);
        $total    = $nights * $room->price_per_night;

        $booking->update([
            'customer_id'    => $request->customer_id,
            'room_id'        => $request->room_id,
            'check_in_date'  => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'nights'         => $nights,
            'total_price'    => $total,
            'status'         => $request->status,
            'notes'          => $request->notes,
        ]);

        // Update room status when checked_out or cancelled
        if (in_array($request->status, ['checked_out', 'cancelled']) && ! in_array($oldStatus, ['checked_out', 'cancelled'])) {
            $room->update(['status' => 'available']);
        }

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Réservation mise à jour avec succès.');
    }

    public function destroy(Booking $booking)
    {
        if ($booking->room && in_array($booking->status, ['confirmed', 'checked_in'])) {
            $booking->room->update(['status' => 'available']);
        }

        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Réservation supprimée.');
    }
}
