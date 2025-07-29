<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;

class TempImagesController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,gif', 
            ]
        ]);
        $image = $request->image;

        if (!empty($image)) {
            $ext = $image->getClientOriginalExtension();
            $newName = time() . '.' . $ext;

            $tempImage = new TempImage();
            $tempImage->name = $newName;
            $tempImage->save();

            // Define paths
            $tempDir = public_path('tempImages');
            $thumbDir = public_path('tempImages/thumb');

            // Create directories if not exist
            if (!file_exists($tempDir)) mkdir($tempDir, 0755, true);
            if (!file_exists($thumbDir)) mkdir($thumbDir, 0755, true);

            // Move original image
            $image->move($tempDir, $newName);

            // Generate thumbnail
            // Generate thumbnail
            $sourcePath = $tempDir . '/' . $newName;
            $thumbPath = $thumbDir . '/' . $newName;
            $img = Image::make($sourcePath)->fit(300, 275);
            $img->save($thumbPath);


            return response()->json([
                'status' => true,
                'image_id' => $tempImage->id,
                'filename' => $newName,
                'imgThumbPath' => asset('tempImages/thumb/' . $newName),
                'message' => 'Image uploaded successfully'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'No image uploaded'
        ]);
    }
}
