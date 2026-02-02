<?php

namespace Database\Seeders;
use App\Models\User;
use App\Models\Admin\Location;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        //
        Location::create([
            'user_id' => 1,
            'name' => 'Gaborone',
            'status' => 1,
        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Tlokweng',
            'status' => 1,
        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Mogoditshane',
            'status' => 1,
        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Francistown',
            'status' => 1,
        ]);


        Location::create([
            'user_id' => 1,
            'name' => 'Palapye',
            'status' => 1,

        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Mahalapye',
            'status' => 1,

        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Serowe',
            'status' => 1,

        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Dibete',
            'status' => 1,

        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Mochudi',
            'status' => 1,

        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Gabane',
            'status' => 1,

        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Tlokweng',
            'status' => 1,

        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Modipane',
            'status' => 1,

        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Topise',
            'status' => 1,

        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Orapa',
            'status' => 1,

        ]);

        Location::create([
            'user_id' => 1,
            'name' => 'Letlhakane',
            'status' => 1,

        ]);


    }
}
