<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreWallpaperRequest;
use App\Http\Requests\Admin\UpdateWallpaperRequest;
use App\Models\Wallpaper;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;


class WallpaperController extends Controller
{
    public function index()
    {
        $wallpaper = Wallpaper::all();
        return view('admin.wallpaper.index', compact('wallpaper'));
    }


    public function create()
    {
        return view('admin.wallpaper.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ]);

        // Upload image
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        } else {
            return back()->withInput()->withErrors(['image' => 'Please upload an image file.']);
        }

        // Create wallpaper record
        Wallpaper::create([
            'title' => $request->title,
            'image' => $imageName, // Store the image file name in the database
        ]);

        return redirect()->route('admin.wallpaper')
                         ->with('success', 'Wallpaper created successfully.');
    }




    
    
    

    // public function store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'title' => 'required',
    //         'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
    //     ]);
    
    //     if ($validator->fails()) {
    //         $errors = $validator->errors()->toJson();
    //         return response()->json(['errors' => $errors], 422);
    //     }
    
    //     // Upload image
    //     if ($request->hasFile('image')) {
    //         $imageName = time().'.'.$request->image->extension();
    //         if (!$request->image->move(public_path('images'), $imageName)) {
    //             return response()->json(['error' => 'Failed to upload image.'], 500);
    //         }
    //     } else {
    //         return response()->json(['error' => 'Please upload an image file.'], 422);
    //     }
    
    //     // Create wallpaper record
    //     $wallpaper = Wallpaper::create([
    //         'title' => $request->title,
    //         'image' => $imageName, // Store the image file name in the database
    //     ]);
    
    //     return response()->json(['message' => 'Wallpaper created successfully.', 'wallpaper' => $wallpaper], 200);
    // }
    
    


    


    // public function store(Request $request)
    // {
    //     // Log the incoming request data
    //     Log::info('Store method called with request data:', $request->all());
    
    //     $validator = Validator::make($request->all(), [
    //         'title' => 'required',
    //         'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:102400',
    //     ]);
    
    //     // Log validation errors if validation fails
    //     if ($validator->fails()) {
    //         Log::error('Validation failed:', $validator->errors()->toArray());
    //         return response()->json(['errors' => $validator->errors()], 422);
    //     }
    
    //     try {
    //         // Check if the request has a file and log it
    //         if ($request->hasFile('image')) {
    //             $imageName = time() . '.' . $request->image->extension();
    //             Log::info('Uploading image:', ['imageName' => $imageName, 'imagePath' => public_path('images')]);
    
    //             if (!$request->image->move(public_path('images'), $imageName)) {
    //                 Log::error('Failed to move the uploaded file.');
    //                 return response()->json(['error' => 'Failed to upload image.'], 500);
    //             }
    //         } else {
    //             Log::error('No image file found in the request.');
    //             return response()->json(['error' => 'Please upload an image file.'], 422);
    //         }
    
    //         // Log success message after moving the file
    //         Log::info('Image uploaded successfully', ['imageName' => $imageName]);
    
    //         // Create wallpaper record and log it
    //         $wallpaper = Wallpaper::create([
    //             'title' => $request->title,
    //             'image' => $imageName,
    //         ]);
    
    //         Log::info('Wallpaper created successfully:', ['wallpaper' => $wallpaper]);
    
    //         return response()->json(['message' => 'Wallpaper created successfully.', 'wallpaper' => $wallpaper], 200);
    //     } catch (\Exception $e) {
    //         // Log the exception message
    //         Log::error('Error uploading wallpaper', ['message' => $e->getMessage()]);
    //         return response()->json(['error' => 'An error occurred while uploading the image.'], 500);
    //     }
    // }

    // public function store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'title' => 'required',
    //         'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:1000000',
    //     ]);
    
    //     if ($validator->fails()) {
    //         return response()->json(['errors' => $validator->errors()], 422);
    //     }
    
    //     try {
    //         if ($request->hasFile('image')) {
    //             $imageName = time() . '.' . $request->image->extension();
    //             if (!$request->image->move(public_path('images'), $imageName)) {
    //                 return response()->json(['error' => 'Failed to upload image.'], 500);
    //             }
    //         } else {
    //             return response()->json(['error' => 'Please upload an image file.'], 422);
    //         }
    
    //         $wallpaper = Wallpaper::create([
    //             'title' => $request->title,
    //             'image' => $imageName,
    //         ]);
    
    //         return response()->json(['message' => 'Wallpaper created successfully.', 'wallpaper' => $wallpaper], 200);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }






    public function edit($id)
    {
        
        $wallpaper = Wallpaper::find($id);
        
        return view('admin.wallpaper.edit',compact('wallpaper'));
        
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg',
        ]);
    
        $wallpaper = Wallpaper::find($id);
    
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($wallpaper->image) {
                Storage::delete(public_path('images/' . $wallpaper->image));
            }
    
            // Upload the new image
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $wallpaper->image = $imageName;
        }
    
        $wallpaper->title = $request->title;
        $wallpaper->save();
    
        return redirect()->route('admin.wallpaper')
                         ->with('success', 'Wallpaper updated successfully.');
    }

    public function destroy($id)
    {
    $wallpaper = Wallpaper::find($id);

    if ($wallpaper->image) {
        Storage::delete(public_path('images/' . $wallpaper->image));
    }

    $wallpaper->delete();

    return redirect()->route('admin.wallpaper')
                     ->with('success', 'Wallpaper deleted successfully.');
    }
}
