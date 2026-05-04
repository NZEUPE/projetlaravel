<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['name' => 'Chambre 101', 'type' => 'single',  'price_per_night' => 50,  'status' => 'available',  'capacity' => 1, 'description' => 'Chambre simple confortable avec vue sur le jardin.'],
            ['name' => 'Chambre 102', 'type' => 'single',  'price_per_night' => 55,  'status' => 'available',  'capacity' => 1, 'description' => 'Chambre simple lumineuse.'],
            ['name' => 'Chambre 201', 'type' => 'double',  'price_per_night' => 85,  'status' => 'occupied',   'capacity' => 2, 'description' => 'Chambre double avec grand lit.'],
            ['name' => 'Chambre 202', 'type' => 'double',  'price_per_night' => 90,  'status' => 'available',  'capacity' => 2, 'description' => 'Chambre double avec balcon.'],
            ['name' => 'Suite Royal', 'type' => 'suite',   'price_per_night' => 200, 'status' => 'available',  'capacity' => 2, 'description' => 'Suite luxueuse avec jacuzzi et vue panoramique.'],
            ['name' => 'Suite Junior','type' => 'suite',   'price_per_night' => 150, 'status' => 'maintenance','capacity' => 2, 'description' => 'Suite junior avec salon séparé.'],
            ['name' => 'Chambre Deluxe 301', 'type' => 'deluxe', 'price_per_night' => 120, 'status' => 'available', 'capacity' => 3, 'description' => 'Chambre deluxe avec vue sur la ville.'],
            ['name' => 'Suite Familiale',    'type' => 'family', 'price_per_night' => 175, 'status' => 'available', 'capacity' => 5, 'description' => 'Appartement familial avec cuisine équipée.'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
