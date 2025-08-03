<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Intervention\Image\ImageManagerStatic as Image;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();
        // Filter by keyword if present
        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%')
              ->orWhere('showOnHome', 'like', '%' . $request->keyword . '%');
        }

        // Final ordering and pagination
        $categories = $query->orderBy('id', 'asc')->paginate(10);

        // If AJAX, return partial view only    
        if ($request->ajax()) {
            return view('admin.category.partials.table', compact('categories'))->render();
        }

        // Otherwise, load full view
        return view('admin.category.list', compact('categories'));
    }



    public function create()
    {
        return view('admin.category.create');
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'slug' => 'required|unique:categories',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        // Save category details
        $category = new Category();
        $category->name = $request->name;
        $category->slug = $request->slug;
        $category->status = $request->status;
        $category->showOnHome = $request->showOnHome;
        $category->save();

        // Process image if uploaded
        if (!empty($request->image_id)) {
            $tempImage = TempImage::find($request->image_id);

            if ($tempImage) {

                $ext = pathinfo($tempImage->name, PATHINFO_EXTENSION);
                $newImageName = $category->id . '.' . $ext;

                $sourcePath = public_path('tempImages/' . $tempImage->name);
                $uploadDir = public_path('uploads/category');
                $thumbDir  = public_path('uploads/category/thumb');

                // Check  directories exist
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }
                if (!File::exists($thumbDir)) {
                    File::makeDirectory($thumbDir, 0755, true);
                }

                // Copy original image
                $destinationPath = $uploadDir . '/' . $newImageName;
                File::copy($sourcePath, $destinationPath);

                // Generate thumbnail
                $thumbnailPath = $thumbDir . '/' . $newImageName;
                $image = Image::make($sourcePath)->resize(450, 600);
                // $image->resize(450, 600);
                $image->fit(450, 600, function ($constraint) {
                    $constraint->upsize();
                });
                $image->save($thumbnailPath);

                // Save image reference in DB
                $category->image = $newImageName;
                $category->save();
            }
        }

        session()->flash('success', 'Category added successfully!');

        return response()->json([
            'status' => true,
            'message' => 'Category added successfully!'
        ]);
    }
    public function edit($categoryId, Request $request)
    {
        $category = Category::find($categoryId);
        if (empty($category)) {
            return redirect()->route('categories.index');
        }

        return view('admin.category.edit', compact('category'));
    }
    public function update(Request $request, $categoryId)
    {

        $category = Category::find($categoryId);
        if (empty($category)) {
            session()->flash('error', 'Record not found.');

            return response()->json([
                'status' => false,
                'notFound' => true,
                'message' => 'Record not found.'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',     
            'slug' => 'required|unique:sub_categories,slug,' . $category->id, 
            // 'slug' => [
            //     'required',
            //     Rule::unique('products')->ignore($category->id),
            // ],


        ]);

        if ($validator->fails()) {

            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        //  update category details
        $category->name = $request->name;
        $category->slug = $request->slug;
        $category->status = $request->status;
        $category->showOnHome = $request->showOnHome;

        $category->save();

        $oldImage = $category->image;

        // Process image if uploaded
        if (!empty($request->image_id)) {
            $tempImage = TempImage::find($request->image_id);

            if ($tempImage) {
                $ext = pathinfo($tempImage->name, PATHINFO_EXTENSION);
                $newImageName = $category->id . '-' . time() . '.' . $ext;

                $sourcePath = public_path('tempImages/' . $tempImage->name);
                $uploadDir = public_path('uploads/category');
                $thumbDir  = public_path('/uploads/category/thumb/');

                // Check  directories exist
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }
                if (!File::exists($thumbDir)) {
                    File::makeDirectory($thumbDir, 0755, true);
                }

                // Copy original image
                $destinationPath = $uploadDir . '/' . $newImageName;
                File::copy($sourcePath, $destinationPath);

                // Generate thumbnail
                $thumbnailPath = $thumbDir . '/' . $newImageName;
                $image = Image::make($sourcePath)->resize(450, 600);
                // $image->resize(450,600);
                $image->fit(450, 600, function ($constraint) {
                    $constraint->upsize();
                });
                $image->save($thumbnailPath);

                // Save image reference in DB
                $category->image = $newImageName;
                $category->save();

                // Delete Old Images
                File::delete(public_path() . '/uploads/category/thumb/' . $oldImage);
                File::delete(public_path() . '/uploads/category/' . $oldImage);
            }
        }

        session()->flash('success', 'Category updated successfully!');

        return response()->json([
            'status' => true,
            'message' => 'Category updated successfully!'
        ]);
    }

    public function destroy($categoryId, Request $request)
    {
        $category = Category::find($categoryId);
        if (empty($category)) {
            // session()->flash('success', 'Category not found.');

            return response()->json([
                'status' => false,
                'message' => 'Record not found.',
            ]);
            // return redirect()->route('categories.index');
        }
        // Delete Old Images
        File::delete(public_path() . '/uploads/category/thumb/' . $category->image);
        File::delete(public_path() . '/uploads/category/' . $category->image);
        $category->delete();
        // session()->flash('success', 'Category deleted successfully');

        return response()->json([
            'status' => true,
            'message' => 'Category deleted successfully',
        ]);
    }
}
