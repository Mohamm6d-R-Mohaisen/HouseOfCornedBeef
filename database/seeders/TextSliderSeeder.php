<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\TextSlider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TextSliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['title' => 'red monk', 'image' => 'frontend_assets/assets/img/home-01/textslider/text-1-4.png'],
            ['title' => 'laEspresso', 'image' => 'frontend_assets/assets/img/home-01/textslider/text-1-4.png'],
            ['title' => 'blue moon meat', 'image' => 'frontend_assets/assets/img/home-01/textslider/text-1-4.png'],
            ['title' => 'maragarito', 'image' => 'frontend_assets/assets/img/home-01/textslider/text-1-4.png'],
            ['title' => 'el diablo', 'image' => 'frontend_assets/assets/img/home-01/textslider/text-1-4.png'],
            ['title' => 'Paksi borito', 'image' => 'frontend_assets/assets/img/home-01/textslider/text-1-4.png'],
            ['title' => 'mint logan', 'image' => 'frontend_assets/assets/img/home-01/textslider/text-1-4.png'],
            ['title' => 'sensi paratha', 'image' => 'frontend_assets/assets/img/home-01/textslider/text-1-4.png'],
        ];

        foreach ($items as $item) {
            TextSlider::create($item);
        }

    }
}
