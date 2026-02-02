<?php

namespace Database\Seeders;

use App\Models\Admin\SubscriptionsPackages;
use Illuminate\Database\Seeder;

class SubscriptionPackagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        SubscriptionsPackages::create([
            'name' => 'Bronze Package - 1 month',
            'pricing' => 50,
            'expires_after' => 30,
        ]);

        SubscriptionsPackages::create([
            'name' => 'Silver Package - 3 month',
            'pricing' => 150,
            'expires_after' => 92,
        ]);

        SubscriptionsPackages::create([
            'name' => 'Gold Package - 6 month',
            'pricing' => 300,
            'expires_after' => 182,
        ]);

        SubscriptionsPackages::create([
            'name' => 'Platimum Package - 12 month',
            'pricing' => 600,
            'expires_after' => 182,
        ]);
    }
}
