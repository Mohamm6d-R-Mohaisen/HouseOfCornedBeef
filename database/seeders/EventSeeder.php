<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::create([
            'title' => 'New Year Celebration',
            'description' => 'Join us for a grand celebration to welcome the New Year with music, dance, and fireworks',
            'date' => '2025-12-30',
            'time' => '8:00pm',
            'location' => 'Main Hall',
            'image' => 'frontend_assets/assets/img/home-01/event/event-1-1.jpg',
            'is_active' => true
        ]);
        Event::create([
            'title' => 'Sunday Karoke Night',
            'description' => 'Join us for a fun night of singing and great food',
            'date' => '2025-12-15',
            'time' => '8:00pm',
            'location' => 'Main Hall',
            'image' => 'frontend_assets/assets/img/home-01/event/event-1-2.jpg',
            'is_active' => true
        ]);
        Event::create([
            'title' => 'Christmas Party',
            'description' => 'Join us for a fun night of singing and great food',
            'date' => '2025-12-30',
            'time' => '8:00pm',
            'location' => 'Main Hall',
            'image' => 'frontend_assets/assets/img/home-01/event/event-1-3.jpg',
            'is_active' => true
        ]);
        Event::create([
            'title' => 'Sunday Karoke Night',
            'description' => 'Join us for a fun night of singing and great food',
            'date' => '2025-12-25',
            'time' => '8:00pm',
            'location' => 'Main Hall',
            'image' => 'frontend_assets/assets/img/home-01/event/event-1-2.jpg',
            'is_active' => true
        ]);
    }
}
