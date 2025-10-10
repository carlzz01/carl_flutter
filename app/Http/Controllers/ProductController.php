<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            [
                'name' => 'Halo-Halo',
                'price' => '₱120',
                'details' => 'A popular cold dessert from the Philippines, Halo-Halo is a mixture of crushed ice, evaporated milk, and various ingredients like sweetened beans, fruits, and jellies.',
                'image' => 'https://assets.bonappetit.com/photos/60e46c6701084801b06de2a3/1:1/w_2560%2Cc_limit/Halo-Halo-Recipe-2021.jpg'
            ],
            [
                'name' => 'Leche Flan',
                'price' => '₱80',
                'details' => 'A rich, creamy custard dessert with a soft caramel topping. It is a classic Filipino dessert that is perfect for any occasion.',
                'image' => 'https://salu-salo.com/wp-content/uploads/2014/09/Leche-Flan-with-Cream-Cheese-7.jpg'
            ],
            [
                'name' => 'Biko',
                'price' => '₱60',
                'details' => 'A sweet, sticky rice cake made with glutinous rice, coconut milk, and brown sugar. It is a popular snack and dessert in the Philippines.',
                'image' => 'https://pilipinasrecipes.com/wp-content/uploads/2017/06/Biko.jpg'
            ],
            [
                'name' => 'Puto',
                'price' => '₱40',
                'details' => 'A steamed rice cake that is a popular breakfast and snack food in the Philippines. It is often served with butter or grated coconut.',
                'image' => 'https://www.recipesbynora.com/wp-content/uploads/2024/02/Puto-with-Cheese-Recipe-featured-image.jpg'
            ]
        ];

        return view('products.index', compact('products'));
    }
}
