<?php

namespace App\Http\Controllers;

use App\Models\FeaturedDeal;
use App\Models\Product;

class DealController extends Controller
{
    public function show($id)
    {
        $deal = FeaturedDeal::with('product.category')->findOrFail($id);

        return view('frontend.deal_detail', compact('deal'));
    }
}
