<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $categories = getCategory();  // call once here
        $data['categories'] = $categories;
        $data['featuredProducts'] = Product::with('product_images')->where('is_featured', 'Yes')
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->take(8)->get();

        $data['latestProducts'] = Product::with('product_images')->where('status', 1)
            ->orderBy('id', 'DESC')
            ->take(8)
            ->get();

        return view('frontend.home', $data);
    }
    public function categoryShow()
    {
        $categorise = Category::with('subCategories')->where('showOnHome', 'Yes');
        // dd($categorise);
        $data['categorise'] = $categorise->get();
        return view('frontend.home', $data);
    }
}
