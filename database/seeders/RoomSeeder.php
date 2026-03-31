<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use Illuminate\Support\Str;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = ['single', 'double', 'suite', 'deluxe'];
        $statuses = ['available', 'occupied', 'reserved', 'cleaning'];

        for ($i = 101; $i <= 120; $i++) {
            Room::create([
                'id' => Str::uuid(),
                'number' => 'RM' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'type' => $types[array_rand($types)],
                'price' => rand(50, 300) * 10,
                'status' => $statuses[array_rand($statuses)],
                'description' => 'Comfortable room with modern amenities.',
                'capacity' => rand(1, 4),
            ]);
        }
    }
}

