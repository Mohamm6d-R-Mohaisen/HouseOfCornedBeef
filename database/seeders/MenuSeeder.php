<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Menus section tabs
        $tabs = [
            'Cocktails', 'Beverage', 'Rump'
        ];

        foreach ($tabs as $i => $tabName) {
            $menu = Menu::create([ 'name' => $tabName ]);
            // Example items for each tab
            for ($j = 1; $j <= 5; $j++) {
                $menu->items()->create([
                    'title' => "$tabName Item $j",
                    'description' => 'Description for ' . $tabName . ' item ' . $j,
                    'price' => rand(5, 50),
                    'image' => 'frontend_assets/assets/img/home-01/meal/meal-list-1-1.jpg',
                    'order' => $j,
                    'is_home' => $j <= 3 // أول 3 عناصر فقط تظهر في الرئيسية
                ]);
            }
        }
    }
}
