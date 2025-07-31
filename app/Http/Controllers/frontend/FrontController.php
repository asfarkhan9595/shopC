<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index() {
         $categorise = Category::with('subCategories')->where('showOnHome','Yes');
        // dd($categorise);
        $data['categorise'] = $categorise->get();
        return view('frontend.home',$data);
    }
    public function categoryShow() {
        $categorise = Category::with('subCategories')->where('showOnHome','Yes');
        // dd($categorise);
        $data['categorise'] = $categorise->get();
        return view('frontend.home',$data);
    }
}
