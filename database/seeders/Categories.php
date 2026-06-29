<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Categories extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category=["Travel","Financial","Food","Tech"];
        foreach($category as $cat)
            {
                Category::create([
                    "name"=>$cat
                ]);
            }


           }
}
