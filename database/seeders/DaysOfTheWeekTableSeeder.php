<?php

namespace Database\Seeders;

use App\Models\Admin\DaysOfTheWeek;
use Illuminate\Database\Seeder;

class DaysOfTheWeekTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $daysOfWeeks = [ 'Monday', 'Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];

        foreach ($daysOfWeeks as $day) {
            # code...
            DaysOfTheWeek::create([
                'user_id' => 2,
                'name' => $day,
                'status' =>1,
            ]);
        }
    }
}
