<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($id)
    {
        // Load category and its products
        $category = Category::with('products')->findOrFail($id);

        return view('frontend.categories.show', compact('category'));
    }

}
