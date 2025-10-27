<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Coca-Cola',
                'category' => 'Food & Beverages',
                'image_url' => 'https://via.placeholder.com/300x200/f8fafc/dc2626?text=Coca-Cola',
                'website_url' => 'https://www.coca-cola.com',
                'description' => 'The world\'s leading beverage company, refreshing the world for over 130 years.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Nestlé',
                'category' => 'Food & Beverages',
                'image_url' => 'https://via.placeholder.com/300x200/f8fafc/dc2626?text=Nestlé',
                'website_url' => 'https://www.nestle.com',
                'description' => 'World\'s largest food and beverage company with trusted brands across all categories.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Unilever',
                'category' => 'Personal Care',
                'image_url' => 'https://via.placeholder.com/300x200/f8fafc/dc2626?text=Unilever',
                'website_url' => 'https://www.unilever.com',
                'description' => 'Leading supplier of personal care, home care and food products.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Procter & Gamble',
                'category' => 'Household',
                'image_url' => 'https://via.placeholder.com/300x200/f8fafc/dc2626?text=P%26G',
                'website_url' => 'https://us.pg.com',
                'description' => 'Trusted household brands that improve everyday life.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Johnson & Johnson',
                'category' => 'Health & Beauty',
                'image_url' => 'https://via.placeholder.com/300x200/f8fafc/dc2626?text=Johnson%27s',
                'website_url' => 'https://www.jnj.com',
                'description' => 'World leader in healthcare products for families.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Kellogg\'s',
                'category' => 'Food & Beverages',
                'image_url' => 'https://via.placeholder.com/300x200/f8fafc/dc2626?text=Kellogg%27s',
                'website_url' => 'https://www.kelloggs.com',
                'description' => 'Breakfast cereals and snacks that families love.',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Samsung',
                'category' => 'Electronics',
                'image_url' => 'https://via.placeholder.com/300x200/f8fafc/dc2626?text=Samsung',
                'website_url' => 'https://www.samsung.com',
                'description' => 'Global leader in electronics and home appliances.',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'LG',
                'category' => 'Appliances',
                'image_url' => 'https://via.placeholder.com/300x200/f8fafc/dc2626?text=LG',
                'website_url' => 'https://www.lg.com',
                'description' => 'Life\'s Good with innovative home appliances and technology.',
                'sort_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
