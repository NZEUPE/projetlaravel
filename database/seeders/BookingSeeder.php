<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $bookings = [
            [
                'customer_id'    => 1,
                'room_id'        => 3,
                'check_in_date'  => Carbon::today()->subDays(2),
                'check_out_date' => Carbon::today()->addDays(3),
                'nights'         => 5,
                'total_price'    => 425.00,
                'status'         => 'checked_in',
                'notes'          => 'Client VIP.',
            ],
            [
                'customer_id'    => 2,
                'room_id'        => 1,
                'check_in_date'  => Carbon::today()->addDays(1),
                'check_out_date' => Carbon::today()->addDays(4),
                'nights'         => 3,
                'total_price'    => 150.00,
                'status'         => 'confirmed',
                'notes'          => null,
            ],
            [
                'customer_id'    => 3,
                'room_id'        => 5,
                'check_in_date'  => Carbon::today()->subDays(10),
                'check_out_date' => Carbon::today()->subDays(7),
                'nights'         => 3,
                'total_price'    => 600.00,
                'status'         => 'checked_out',
                'notes'          => 'Séjour anniversaire.',
            ],
        ];

        foreach ($bookings as $data) {
            $booking = Booking::create($data);

            $tax   = round($booking->total_price * 0.10, 2);
            $total = $booking->total_price + $tax;

            Invoice::create([
                'booking_id'     => $booking->id,
                'invoice_number' => 'INV-' . date('Y') . '-' . str_pad($booking->id, 6, '0', STR_PAD_LEFT),
                'amount'         => $booking->total_price,
                'tax_amount'     => $tax,
                'total_amount'   => $total,
                'status'         => $booking->status === 'checked_out' ? 'paid' : 'unpaid',
                'payment_method' => $booking->status === 'checked_out' ? 'cash' : null,
                'paid_at'        => $booking->status === 'checked_out' ? now() : null,
            ]);
        }
    }
}
