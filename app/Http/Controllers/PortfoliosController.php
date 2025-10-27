<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfoliosController extends Controller
{
    public function show($title)
    {
        $portfolios = [
            [
                'id' => 1,
                'img' => 'assets/images/portfolio/1.jpg', 
                'title' => 'Mockup Collection', 
                'name' => 'Abstract', 
            ],
            [
                'id' => 2,
                'img' => 'assets/images/portfolio/2.jpg', 
                'title' => 'The Leaf and Letter', 
                'name' => 'Abstract', 
            ],
            [
                'id' => 3,
                'img' => 'assets/images/portfolio/3.jpg', 
                'title' => 'The Papers', 
                'name' => 'Abstract', 
            ],
            [
                'id' => 4,
                'img' => 'assets/images/portfolio/4.jpg', 
                'title' => 'The Headphones', 
                'name' => 'Abstract', 
            ],
            [
                'id' => 5,
                'img' => 'assets/images/portfolio/5.jpg', 
                'title' => 'The Projects', 
                'name' => 'Abstract', 
            ],
            [
                'id' => 6,
                'img' => 'assets/images/portfolio/6.jpg', 
                'title' => 'The Cup of Coffee', 
                'name' => 'Abstract', 
            ],
            [
                'id' => 7,
                'img' => 'assets/images/portfolio/7.jpg', 
                'title' => 'The Pen and Books', 
                'name' => 'Abstract', 
            ],
            [
                'id' => 8,
                'img' => 'assets/images/portfolio/8.jpg', 
                'title' => 'The Leaf and Books', 
                'name' => 'Abstract', 
            ]
        ];

        // Find the course by ID
        $item = collect($portfolios)->first(function ($portfolio) use ($title) {
            return Str::slug($portfolio['title']) === $title;
        });

        // If course not found, return 404 error
        if (!$item) {
            abort(404);
        }

        // Return the view and pass the course data to the view
        return view('portfolio-detail', compact('item'));
    }
}