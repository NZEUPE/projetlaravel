<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'Alice Dupont',   'email' => 'alice@example.com',   'phone' => '+237 699 000 001', 'preferences' => 'Chambre calme, étage élevé.', 'id_number' => 'CM123456'],
            ['name' => 'Bob Martin',     'email' => 'bob@example.com',     'phone' => '+237 699 000 002', 'preferences' => 'Vue sur piscine.',            'id_number' => 'CM234567'],
            ['name' => 'Claire Nzeupe',  'email' => 'claire@example.com',  'phone' => '+237 699 000 003', 'preferences' => 'Lit king size.',              'id_number' => 'CM345678'],
            ['name' => 'David Essomba',  'email' => 'david@example.com',   'phone' => '+237 699 000 004', 'preferences' => null,                          'id_number' => 'CM456789'],
            ['name' => 'Eve Kamga',      'email' => 'eve@example.com',     'phone' => '+237 699 000 005', 'preferences' => 'Chambre non-fumeur.',          'id_number' => 'CM567890'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
