<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Category::insert([
            [
                'title' => 'Coctails',
                'subtitle' => 'Mixed drinks',
                'image' => 'frontend_assets/assets/img/home-01/categ/cat-reveal-1.png',
            ],
            [
                'title' => 'LaMenu',
                'subtitle' => 'main courses',
                'image' => 'frontend_assets/assets/img/home-01/categ/cat-reveal-2.png',
            ],
            [
                'title' => 'Cola List',
                'subtitle' => 'Cola, Drink',
                'image' => 'frontend_assets/assets/img/home-01/categ/cat-reveal-3.png',
            ],
            [
                'title' => 'SwinnCo',
                'subtitle' => 'Mocktel, Juice',
                'image' => 'frontend_assets/assets/img/home-01/categ/cat-reveal-1.png',
            ],
        ]);
    }
}
