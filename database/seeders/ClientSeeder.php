<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Faq;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Client::create([
            'name' => 'TechCorp Inc.',
            'logo' => 'frontend_assets/assets/img/home-01/brand/brand-1-1.png',
            'link' => 'https://www.techcorp.com',
        ]);

        Client::create([
            'name' => 'Global Solutions',
            'logo' => 'frontend_assets/assets/img/home-01/brand/brand-1-1.png',
            'link' => 'https://www.globalsolutions.com',
        ]);

        Client::create([
            'name' => 'Smart Innovations',
            'logo' => 'frontend_assets/assets/img/home-01/brand/brand-1-1.png',
            'link' => 'https://www.smartinnovations.io',
        ]);
    }
}
