<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SubCategory;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;



class ProductController extends Controller
{

    public function index(Request $request)
    {
        $query  = Product::with('product_images')->latest('id');
        if ($request->filled('keyword')) {
        $query->where('title', 'like', '%' . $request->keyword . '%');
    }
         $products = $query->paginate(7);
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
            'price'             => 'required|numeric|min:0',
            'sku'               => 'required|string|max:100|unique:products,sku',
            'track_qty'         => 'required|in:Yes,No',
            'category_id'          => 'required|numeric|exists:categories,id',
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
        if (!empty($request->image_array)) {
            foreach ($request->image_array as $temp_image_id) {
                $tempImageInfo = TempImage::find($temp_image_id);
                if (!$tempImageInfo) {
                    continue; // skip if not found
                }

                $sourcePath = public_path('tempImages/' . $tempImageInfo->name);
                if (!File::exists($sourcePath)) {
                    Log::warning("Temp image not found: $sourcePath");
                    continue; // skip missing files early
                }

                // Get extension
                $ext = pathinfo($tempImageInfo->name, PATHINFO_EXTENSION);

                // Create ProductImage record (initially empty)
                $productImage = new ProductImage();
                $productImage->product_id = $product->id;
                $productImage->image = 'NULL';
                $productImage->save();

                // Generate new image name
                $imageName = $product->id . '-' . $productImage->id . '-' . time() . '.' . $ext;

                // Update DB with final name
                $productImage->image = $imageName;
                $productImage->save();

                // Ensure directories exist
                File::ensureDirectoryExists(public_path('uploads/product/large'), 0755, true);
                File::ensureDirectoryExists(public_path('uploads/product/small'), 0755, true);

                $largePath = public_path('uploads/product/large/' . $imageName);
                $smallPath = public_path('uploads/product/small/' . $imageName);
                // ✅ Generate Large Image (1400px wide)
                $image = Image::make($sourcePath);
                $image->resize(1400, null, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $image->save($largePath);

                // ✅ Generate Small Image (300x300)
                $image = Image::make($sourcePath);
                $image->fit(300, 300);
                $image->save($smallPath);
                if (!File::exists($sourcePath)) {
                    Log::warning("Temp image not found: $sourcePath");
                    continue;
                }
                // Optionally: Delete the temp image and thumb
                File::delete($sourcePath);
                File::delete(public_path('tempImages/thumb/'.$tempImageInfo->name));
                $tempImageInfo->delete();
            }
        }
        session()->flash('success', 'Product added successfully.');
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

    public function edit($product_id, Request $request)
    {
        echo $product_id;
    }

    public function update() {}

    public function destroy(Request $request)
    {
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
