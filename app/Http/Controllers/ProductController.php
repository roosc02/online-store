<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            [
                'id' => 1,
                'name' => 'TV',
                'price' => 500,
                'image' => 'https://placehold.co/300x200?text=TV'
            ],
            [
                'id' => 2,
                'name' => 'iPhone',
                'price' => 900,
                'image' => 'https://placehold.co/300x200?text=iPhone'
            ],
            [
                'id' => 3,
                'name' => 'Chromecast',
                'price' => 30,
                'image' => 'https://placehold.co/300x200?text=Chromecast'
            ],
            [
                'id' => 4,
                'name' => 'Glasses',
                'price' => 100,
                'image' => 'https://placehold.co/300x200?text=Glasses'
            ]
        ];

        return view('products.index', compact('products'));
    }
}