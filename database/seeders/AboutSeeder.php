<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\OpeningHour;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $about = About::create([
            'main_image' => 'frontend_assets/assets/img/home-02/about/ab-2-1.jpg',
            'side_image_1' => 'frontend_assets/assets/img/home-01/about/ab-thumb-1-2.jpg',
            'side_image_2' => 'frontend_assets/assets/img/home-01/about/ab-thumb-1-3.jpg',
            'title' => 'Around the world, one plate at a time',
            'button_text' => 'Find a Table',
            'button_link' => '/contact_us',
        ]);

        $about->tabs()->createMany([
            ['tab_title' => 'Dance', 'tab_content' => 'Welcome to La.Revi, one of the best restaurants...', 'is_active' => true],
            ['tab_title' => 'Drink', 'tab_content' => 'Enjoy amazing drinks in a stunning atmosphere...', 'is_active' => false],
            ['tab_title' => 'Enjoy', 'tab_content' => 'Experience joy with every bite...', 'is_active' => false],
        ]);

        OpeningHour::insert([
            ['about_id' => 1, 'day' => 'Monday', 'from' => '09:30', 'to' => '07:30', 'is_closed' => false],
            ['about_id' => 1, 'day' => 'Tuesday', 'from' => null, 'to' => null, 'is_closed' => true],
            ['about_id' => 1, 'day' => 'Wednesday', 'from' => '09:30', 'to' => '07:30', 'is_closed' => false],
            ['about_id' => 1, 'day' => 'Thursday', 'from' => null, 'to' => null, 'is_closed' => true],
            ['about_id' => 1, 'day' => 'Friday', 'from' => '09:30', 'to' => '07:30', 'is_closed' => false],
            ['about_id' => 1, 'day' => 'Saturday', 'from' => '09:30', 'to' => '07:30', 'is_closed' => false],
            ['about_id' => 1, 'day' => 'Sunday', 'from' => null, 'to' => null, 'is_closed' => true],
        ]);
    }
}
