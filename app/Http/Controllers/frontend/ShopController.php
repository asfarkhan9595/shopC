<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request, $categorySlug = '', $subCategorySlug = '')
    {

        $selectedCategory = '';
        $selectedSubCategory = '';
        $brandsArray = [];
      

        $data['categories'] = Category::orderBy('name', 'ASC')
            ->with('subCategories')
            ->where('status', 1)
            ->get();
        // $data['products'] = Product::orderBy('id', 'DESC')
        //     ->where('status', 1);

        $data['brands'] = Brand::where('status', 1)
            ->orderBy('name', 'ASC')
            ->get();
        $products = Product::orderBy('id', 'DESC')
            ->where('status', 1);

        // Filter by category slug
        if (!empty($categorySlug)) {
            $category  = Category::where('slug', $categorySlug)->first();
            if ($category ) {
                $products =  $products->where('category_id', $category ->id);
                $selectedCategory = $category ->id;
            }
        }

        // Filter by subcategory slug
        if (!empty($subCategorySlug)) {
            $subCategory = SubCategory::where('slug', $subCategorySlug)->first();
            if ($subCategory) {
                $products =  $products->where('sub_category_id', $subCategory->id);
                $selectedSubCategory = $subCategory->id;
            }
        }
          if(!empty($request->get('brand'))) {

            $brandsArray = explode(',',$request->get('brand'));
        }

        $products = $products->whereIn('brand_id',$brandsArray);
        $data['selectedCategory'] = $selectedCategory;
        $data['selectedSubCategory'] = $selectedSubCategory;
        $data['products'] = $products->get();
        $data['brandsArray'] = $brandsArray;
        return view('frontend.shop', $data);
    }
}
