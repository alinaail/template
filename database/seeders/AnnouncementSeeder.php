<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $announcements = [
            [
                'title' => 'Grand Opening Sale',
                'description' => 'Enjoy up to 30% off on selected items during our grand opening celebration. Fresh produce, household essentials, and more!',
                'icon' => 'uil-megaphone',
                'color' => 'orange',
                'link_text' => 'Read More',
                'link_url' => '#contact',
                'announcement_date' => '2025-10-25',
                'is_active' => true,
            ],
            [
                'title' => 'New Online Store',
                'description' => 'Shop from the comfort of your home! Our new online platform offers convenient delivery across Malé with same-day service.',
                'icon' => 'uil-shopping-cart',
                'color' => 'green',
                'link_text' => 'Visit Store',
                'link_url' => 'https://www.redwave.mv',
                'announcement_date' => '2025-10-20',
                'is_active' => true,
            ],
            [
                'title' => 'Extended Hours',
                'description' => 'We\'re now open from 6:00 AM to 12:00 AM daily to better serve your shopping needs. More convenience, same great service!',
                'icon' => 'uil-clock',
                'color' => 'blue',
                'link_text' => 'Contact Us',
                'link_url' => '#contact',
                'announcement_date' => '2025-10-22',
                'is_active' => true,
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }
    }
}
