<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            [
                'title' => 'Breaking Bad',
                'type' => 'Movie Series',
             
            ],
            [
                'title' => 'Prison Break',
                'type' => 'Movie Series',
           
            ],
            [
                'title' => 'Shawshank Redemption',
                'type' => 'Movie',

            ],
            [
                'title' => 'First 50 dates',
                'type' => 'Movie',

            ]
        ];

        return view('products', compact('products'));
    }
}