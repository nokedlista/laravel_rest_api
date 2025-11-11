<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Bogyós', 'Magyaros'];
        foreach($categories as $category)
        {
            $entity = new Category();
            $entity->name = $category;
            $entity->save();
        }
    }
}
