<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run()
    {
        $locations = ['Banani', 'Gulshan', 'Dhanmondi', 'Mohakhali', 'Uttora'];

        foreach ($locations as $name) {
            Location::create(['name' => $name]);
        }
    }
}
