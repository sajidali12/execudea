<?php

namespace App\Http\Controllers;

use App\Models\ShopifyStore;

class ShopifyPortfolioController extends Controller
{
    public function index()
    {
        $stores = ShopifyStore::active()->ordered()->get();
        $categories = $stores->pluck('category')->unique()->values();

        return view('shopify-portfolio', compact('stores', 'categories'));
    }
}
