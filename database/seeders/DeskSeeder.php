<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Desk;
use App\Models\Location;

class DeskSeeder extends Seeder
{
    public function run()
    {
        $locations = Location::all(); // Get all locations

        foreach ($locations as $location) {
            for ($i = 1; $i <= 10; $i++) {
                Desk::create([
                    'desk_number' => $i,
                    'location_id' => $location->id
                ]);
            }
        }
    }
}
