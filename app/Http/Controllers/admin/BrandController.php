<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BrandController extends Controller
{

    public function index(Request $request)
    {
        $brands = Brand::latest('id');
        
        if (!empty($request->get('keyword'))) {
            $brands = $brands->where('brands.name', 'like', '%' . $request->get('keyword') . '%');
        }
        
        $data['brands'] = $brands->paginate(10);
        return view('admin.brands.list', $data);
    }
    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'slug' => 'required|unique:brands',

        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'error' => $request->error()
            ]);
        }
        $brands = new Brand();
        $brands->name = $request->name;
        $brands->slug = $request->slug;
        $brands->status = $request->status;
        $brands->save();
        session()->flash('success', 'Brand added successfully.');
        return response()->json([
            'status' => true,
            'message' => 'Brand added successfully.'
        ]);
    }

    public function edit($brand_id, Request $request)
    {
        $brand = Brand::find($brand_id);
        if (empty($brand)) {
            return redirect()->route('admin.brand.index');
        }
        $data['brand'] = $brand;
        return view('admin.brands.edit', $data);
    }

    public function update($brand_id, Request $request)
    {

        $brand = Brand::find($brand_id);
        if (empty($brand)) {
            session()->flash('error', 'Record not found');
            return response()->json([
                'status' => false,
                'notFound' => true
            ]);
        }


        $brand->name = $request->name;
        $brand->slug = $request->slug;
        $brand->status = $request->status;
        $brand->save();
        session()->flash('success', 'Brand updated successfully.');

        return response()->json([
            'status' => true,
            'message' => 'Brand updated successfully.'
        ]);
    }

    public function destroy($brand_id, Request $request)
    {
        $brand = Brand::find($brand_id);
        if (empty($brand)) {
            return response()->json([
                'status' => false,
                'notFound' => true,
                'message' => 'Record not found.'
            ]);
        }
        $brand->delete();
        session()->flash('success', 'Brand deteled successfully.');
        return response()->json([
            'status' => true,
            'message' => 'Brand deteled successfully.'
        ]);
    }
}
