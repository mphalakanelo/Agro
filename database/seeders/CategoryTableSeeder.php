<?php

namespace Database\Seeders;

use App\Models\Admin\Category;
use Illuminate\Database\Seeder;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $categories = [
            'catering',
            'education',
            'transportation',
            'digital-media',
            'insurance',
            'health',
            'education',
            'security-services',
            'cleaning',
            'food',
            'entertainment',
            'beauty',
            'apparel'.
            'government-services',
            'electronics',
            'resturants',
            'fitness and personal health',
            'superstores',
            'hotels and accomodations',
            'insurance',
            'non-governmental organization',
            'waste-management'


        ];

        foreach($categories as $category){
            Category::create([
                'user_id' =>1,
                'name' => $category,
                'status' =>1,
            ]);
        }
    }
}
