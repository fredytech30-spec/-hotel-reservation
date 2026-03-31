<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'John Doe',
                'john@example.com',
                '+1-555-0101',
                '123 Main St, City',
            ],
            [
                'Jane Smith',
                'jane@example.com',
                '+1-555-0102',
                '456 Oak Ave, Town',
            ],
            [
                'Bob Johnson',
                'bob@example.com',
                '+1-555-0103',
                '789 Pine Rd, Village',
            ],
            // Add more demo customers
        ];

        foreach ($customers as $customer) {
            Customer::create([
                'id' => Str::uuid(),
                'name' => $customer[0],
                'email' => $customer[1],
                'phone' => $customer[2],
                'address' => $customer[3],
            ]);
        }
    }
}

