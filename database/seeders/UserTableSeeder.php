<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $userSuperAdmin =  User::create([
            'email' => 'admin@admin.com',
            'cellphone' => '76710242',
            'status' => 1,
            'verified' => 1,
            'password' => Hash::make('111111'),
            'last_login_time' => Carbon::now(),

        ]);

        UserProfile::create([
            'user_id' => $userSuperAdmin->id,
            'firstname' => 'Admin',
            'lastname' => 'Admin',
            'gender' => 1,
            'date_of_birth' => Carbon::now()->format('Y-m-d'),

        ]);

        $userAdmin =  User::create([
            'email' => 'pako@solidcareservices.com',
            'status' => 1,
            'cellphone' => '77068872',
            'verified' => 1,
            'password' => Hash::make('111111'),
            'last_login_time' => Carbon::now(),

        ]);

        UserProfile::create([
            'user_id' => $userAdmin->id,
            'firstname' => 'Pako',
            'lastname' => 'Kenewendo',
            'gender' => 1,
            'date_of_birth' => Carbon::now()->format('Y-m-d'),

        ]);

        $userAdminTwo =  User::create([
            'email' => 'dev@solidcareservices.com',
            'cellphone' => '77068873',
            'status' => 1,
            'verified' => 1,
            'password' => Hash::make('111111'),
            'last_login_time' => Carbon::now(),

        ]);

        UserProfile::create([
            'user_id' => $userAdminTwo->id,
            'firstname' => 'Dev',
            'lastname' => 'Ops',
            'gender' => 1,
            'date_of_birth' => Carbon::now()->format('Y-m-d'),

        ]);

        $userAgent = User::create([
            'email' => 'agent@admin.com',
            'cellphone' => '71234567',
            'status' => 1,
            'verified' => 1,
            'password' => Hash::make('111111'),
            'last_login_time' => Carbon::now(),

        ]);

        UserProfile::create([
            'user_id' => $userAgent->id,
            'firstname' => 'Agent',
            'lastname' => 'Agent',
            'gender' => 1,
            'date_of_birth' => Carbon::now()->format('Y-m-d'),

        ]);
    }
}
