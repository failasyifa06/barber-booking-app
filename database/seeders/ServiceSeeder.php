<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::create([
            'name' => 'Hair Cut Basic',
            'price' => 35000,
            'duration' => 30,
            'description' => 'Potong rambut basic modern style.',
            'image' => 'haircut.jpg',
        ]);

        Service::create([
            'name' => 'Hair Cut Premium',
            'price' => 50000,
            'duration' => 45,
            'description' => 'Hair cut premium + styling.',
            'image' => 'premium.jpg',
        ]);

        Service::create([
            'name' => 'Hair Coloring',
            'price' => 120000,
            'duration' => 90,
            'description' => 'Pewarnaan rambut premium.',
            'image' => 'coloring.jpg',
        ]);

        Service::create([
            'name' => 'Shaving Beard',
            'price' => 25000,
            'duration' => 20,
            'description' => 'Rapikan jenggot dan kumis.',
            'image' => 'beard.jpg',
        ]);
    }
}