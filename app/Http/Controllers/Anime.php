<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class Anime extends Controller
{
    public function welcome()
    {
        $genres = Http::get('https://api.jikan.moe/v4/genres/anime')->json();
        $products = Product::all();
        return view('welcome', compact('genres', 'products'));
    }


    public function category($id)
    {
        $genres = Http::get("https://api.jikan.moe/v4/anime?genres=$id")->json();
        return view('category', compact('genres'));
    }

    public function anime($id)
    {
        $anime = Http::get('https://api.jikan.moe/v4/anime/' . $id)->json();

        return view('anime', compact('anime'));
    }
}
