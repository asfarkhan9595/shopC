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

        $data['brands'] = Brand::where('status', 1)
            ->orderBy('name', 'ASC')
            ->get();
        $products = Product::where('status', 1);

        // Filter by category slug
        if (!empty($categorySlug)) {
            $category  = Category::where('slug', $categorySlug)->first();
            if ($category) {
                $products =  $products->where('category_id', $category->id);
                $selectedCategory = $category->id;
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

        //  Filter by brand range
        if (!empty($request->get('brand'))) {

            $brandsArray = explode(',', $request->get('brand'));
            $products = $products->whereIn('brand_id', $brandsArray);
        }

        //  Filter by price range

        $min = $request->has('price_min') ? (int) $request->price_min : 0;
        $max = $request->has('price_max') ? (int) $request->price_max : 2000;

        if ($max >= 2000) {
            $products = $products->where('price', '>=', $min);
        } else {
            $products = $products->whereBetween('price', [$min, $max]);
        }


        if ($request->get('sort') != null) {
            $sort = $request->get('sort');

            if ($sort == 'price_desc') {
                $products = $products->orderBy('price', 'DESC');
            } elseif ($sort == 'price_asc') {
                $products = $products->orderBy('price', 'ASC');
            } else {
                $products = $products->orderBy('id', 'DESC'); // latest by default
            }
        }



        $products =  $products->paginate(5);

        $data['brandsArray'] = $brandsArray;
        $data['selectedCategory'] = $selectedCategory;
        $data['selectedSubCategory'] = $selectedSubCategory;
        $data['priceMax'] = $max;
        $data['priceMin'] = $min;


        $data['products'] = $products;
        return view('frontend.shop', $data);
    }

    public function productDetails($lsug)
    {

        $products = Product::where('slug', $lsug)->with('product_images')->first();

        if ($products == null) {
            abort(404);
        }
       
        // fetch related product
        $relatedProducts = collect();
        if ($products->related_products != null) {
            $productArray = explode(',', $products->related_products);
            $relatedProducts =  Product::whereIn('id', $productArray)->with('product_images')->get();
        }
        $data['product'] = $products;
        $data['relatedProducts'] = $relatedProducts;
        return view('frontend.product', $data);
    }
}
