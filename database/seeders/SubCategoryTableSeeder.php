<?php

namespace Database\Seeders;

use App\Models\Admin\SubCategory;
use Illuminate\Database\Seeder;

class SubCategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $cleaningsubcategory = [
            'Industrial-cleaning',
            'Cleaning-Supplies',
            'Dry-Cleaning',

        ];

        foreach($cleaningsubcategory as $cleaningsubcategory){
            SubCategory::create([
                'user_id' =>1,
                'category_id' =>9,
                'name' => $cleaningsubcategory,
                'status' =>1,
            ]);
        }

        $landscapingsubcategory = [
            'Land-Art',
            'Cityscapes',
            'Land-Forms',
            'Lawns',
            'Sustainable-Gardening',
            'Cultural-Landscaping',
            'Land-Management',

        ];

        foreach($landscapingsubcategory as $landscapingsubcategory){
            SubCategory::create([
                'user_id' =>1,
                'category_id' =>3,
                'name' => $landscapingsubcategory,
                'status' =>1,
            ]);
        }

        $digitalmediasubcategory = [
            'Facebook Marketing',
            'Instagram Marketing',
            'Twitter Marketing',
            'Radio Marketing',
            'Billbord Marketing',

        ];

        foreach($digitalmediasubcategory as $digitalmediasubcategory){
            SubCategory::create([
                'user_id' =>1,
                'category_id' =>4,
                'name' => $digitalmediasubcategory,
                'status' =>1,
            ]);
        }

    }
}
