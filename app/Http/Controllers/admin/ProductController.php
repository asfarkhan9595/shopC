<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Expr\FuncCall;

class ProductController extends Controller
{

    public function index() {
        $products = Product::orderBy('title')->get();
        return view('admin.products.list', compact('products'));
    }

    public function create()
    {

        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'title'             => 'required',
            'slug'              => 'required|string|max:255|unique:products,slug',
            'description'       => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'compare_price'     => 'nullable|numeric|min:0',
            'sku'               => 'required|string|max:100|unique:products,sku',
            'barcode'           => 'nullable|string|max:100',
            'track_qty'         => 'required|in:Yes,No',
            'status'            => 'nullable|in:1,0',
            'category_id'          => 'required|numeric|exists:categories,id',
            'sub_category_id'   => 'nullable|numeric|exists:sub_categories,id',
            'brand_id'          => 'nullable|numeric|exists:brands,id',
            'is_featured'       => 'required|in:Yes,No',
        ];

        if ($request->track_qty === 'Yes') {
            $rules['qty'] = 'required|numeric|min:0';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'error' => $validator->errors(),
            ]);
        }
        $product = new Product();
        $product->title = $request->title;
        $product->slug = $request->slug;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->compare_price = $request->compare_price;
        $product->sku = $request->sku;
        $product->barcode = $request->barcode;
        $product->track_qty = $request->track_qty;
        $product->qty = $request->track_qty === 'Yes' ? $request->qty : null;
        $product->status = $request->status;
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->brand_id = $request->brand_id;
        $product->is_featured = $request->is_featured;

        $product->save();
        session()->flash('success','Product added successfully.');
        return response()->json([
            'status' => true,
            'message' => 'Product added successfully.'
        ]);
    }


    public function getSubcategories(Request $request)
    {
        $subCategories  = SubCategory::where('category_id', $request->category_id)
            ->orderBy('name')->get();
        return response()->json([
            'status' => true,
            'subCategories' =>  $subCategories,
        ]);
    }

    public function edit($product_id,Request $request) {
        echo $product_id;
    }

    public function update() {

    }

    public function destroy(Request $request) {
        $product = Product::find($request->id);
        if (empty($product)) {
            session()->flash('error', 'Record not found.');

            return response()->json([
                'status' => false,
                 'notFound' => true,
                'message' => 'Record not found.',
            ]);
           
        }
        $product->delete();

        session()->flash('success', 'Product deleted successfully');

        return response()->json([
            'status' => true,
            'message' => 'Product deleted successfully',
        ]);
    }
}
