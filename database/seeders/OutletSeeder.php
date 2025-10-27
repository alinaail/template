<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OutletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Outlet::create([
            'name' => 'Redwave Male Central',
            'address' => 'Majeedhee Magu, Male 20026, Maldives',
            'phone' => '+960 330-5555',
            'opening_hours' => '6:00 AM - 11:00 PM',
            'description' => 'Our flagship store in the heart of Male, offering the widest selection of groceries and household items.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        \App\Models\Outlet::create([
            'name' => 'Redwave Hulhumale',
            'address' => 'Nirolhu Magu, Hulhumale 23000, Maldives',
            'phone' => '+960 330-6666',
            'opening_hours' => '7:00 AM - 10:00 PM',
            'description' => 'Modern supermarket serving the growing Hulhumale community with fresh products and convenient shopping.',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        \App\Models\Outlet::create([
            'name' => 'Redwave Vilimale',
            'address' => 'Lily Magu, Vilimale 08030, Maldives',
            'phone' => '+960 330-7777',
            'opening_hours' => '8:00 AM - 9:00 PM',
            'description' => 'Convenient neighborhood store providing essential groceries and daily necessities to Vilimale residents.',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        \App\Models\Outlet::create([
            'name' => 'Redwave Express Airport',
            'address' => 'Velana International Airport, Hulhule Island, Maldives',
            'phone' => '+960 330-8888',
            'opening_hours' => '24/7',
            'description' => '24-hour convenience store for travelers, offering snacks, beverages, and travel essentials.',
            'is_active' => true,
            'sort_order' => 4,
        ]);
    }
}
