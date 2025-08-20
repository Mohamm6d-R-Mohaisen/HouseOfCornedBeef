<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Section::create([
            'key' => 'menu_section',
            'title' => 'Menu',
            'description' => 'We offer a variety of services to meet your needs.',
            'is_active' => true,
        ]);
        Section::create([
            'key' => 'service_section',
            'title' => 'Menu',
            'description' => 'We offer a variety of services to meet your needs.',
            'is_active' => true,
        ]);
        Section::create([
            'key' => 'category_section',
            'title' => 'Category',
            'description' => 'We offer a variety of services to meet your needs.',
            'is_active' => true,
        ]);
        Section::create([
            'key' => 'contact_section',
            'title' => 'Contact',
            'description' => 'We offer a variety of services to meet your needs.',
            'is_active' => true,
        ]);
       Section::create([
            'key' => 'testimonial_section',
            'title' => 'Testimonial',
            'description' => '',
            'is_active' => true,
        ]);
        Section::create([
            'key' => 'text_slider_section',
            'title' => 'Text slider',
            'description' => '',
            'is_active' => true,
        ]);
        Section::create([
            'key' => 'event_section',
            'title' => 'Event',
            'description' => '',
            'is_active' => true,
        ]);
        Section::create([
            'key' => 'instagram_section',
            'title' => 'Instagram',
            'description' => '',
            'is_active' => true,
        ]);
        Section::create([
            'key' => 'client_section',
            'title' => 'Client',
            'description' => '',
            'is_active' => true,
        ]);
    }
}