<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();
        // Filter by keyword if present
        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        // Final ordering and pagination
        $categories = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();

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
            // 'status' => 'required',
        ]);
        if ($validator->passes()) {
            $category = new Category();
            $category->name = $request->name;
            $category->slug = $request->slug;
            $category->status = $request->status;
            $category->save();


            // Save Image here

            if (!empty($request->image_id)) {
                $tempImage = TempImage::find($request->image_id);
            };

            session()->flash('success', 'Category added successfully!');


            return response()->json([
                'status' => true,
                'message' => 'Category added successfully!'

            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }
    public function edit() {}
    public function update() {}
    public function destroy() {}
}
