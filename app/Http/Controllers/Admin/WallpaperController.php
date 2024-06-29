<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreWallpaperRequest;
use App\Http\Requests\Admin\UpdateWallpaperRequest;
use App\Models\Wallpaper;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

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
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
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
