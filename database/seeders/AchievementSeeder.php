<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $achievements = [
            ['title' => 'Happy Clients', 'image' => 'frontend_assets/assets/img/history/history-1-2.jpg', 'year' => '2020'],
            ['title' => 'Projects Done', 'image' => 'frontend_assets/assets/img/history/history-1-2.jpg', 'year' => '2022'],
            ['title' => 'Awards', 'image' => 'frontend_assets/assets/img/history/history-1-2.jpg', 'year' => '2023'],
            ['title' => 'Team Members', 'image' => 'frontend_assets/assets/img/history/history-1-2.jpg', 'year' => '2025'],
        ];

        foreach ($achievements as $achievement) {
            Achievement::create($achievement);
        }
    }
}
