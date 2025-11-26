<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FeaturedDeal;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontendController extends Controller
{
    public function homeFrontend(Request $request){

        $categories = Category::withCount('products')->get();

        $baseDealQuery = FeaturedDeal::with('product.category')
            ->whereHas('product');

        $mainDeal = (clone $baseDealQuery)
            ->where('is_main_deal', true)
            ->first();

        if (!$mainDeal) {
            $mainDeal = $baseDealQuery->first();
        }

        $products = Product::with('category')->get();

        return view('frontend.home', compact('products', 'categories', 'mainDeal'));
    }

    public function contact(Request $request){
        return view('frontend.contact');
    }
    public function about(Request $request){
        return view('frontend.about');
    }
    public function freshFruitsShop(Request $request){
        $categoryId = $request->query('category');

        if ($categoryId) {
            $products = Product::where('category_id', $categoryId)->get();
        } else {
            $products = Product::all();
        }

        $categories = Category::withCount('products')->get();

        return view('frontend.fresh-fruits-shop', compact('products', 'categories', 'categoryId'));
    }
}
