<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wallpaper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WallpaperController extends Controller
{
    /**
     * Display a listing of the wallpaper.
     */
    public function index()
    {
        $wallpaper = Wallpaper::all();
        return view('admin.wallpaper.index', compact('wallpaper'));
    }

    /**
     * Show the form for creating a new wallpaper.
     */
    public function create()
    {
        return view('admin.wallpaper.create');
    }

    /**
     * Store a newly created wallpaper in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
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

    /**
     * Display the specified wallpaper.
     */
    public function show(Wallpaper $wallpaper)
    {
        return view('wallpaper.show', compact('wallpaper'));
    }

    /**
     * Show the form for editing the specified wallpaper.
     */
    // public function edit(Wallpaper $wallpaper)
    // {
    //     return view('wallpaper.edit', compact('wallpaper'));
    // }
    public function edit($id)
    {
        
        $wallpaper = Wallpaper::find($id);
        
        return view('admin.wallpaper.edit',compact('wallpaper'));
        
    }

    /**
     * Update the specified wallpaper in storage.
     */
    public function update(Request $request, Wallpaper $wallpaper)
    {
        $request->validate([
            'title' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $request->validate([
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            Storage::delete($wallpaper->image_path);
            $wallpaper->image_path = 'images/' . $imageName;
        }

        $wallpaper->title = $request->title;
        $wallpaper->save();

        return redirect()->route('wallpaper.index')
                         ->with('success', 'Image updated successfully.');
    }

    /**
     * Remove the specified wallpaper from storage.
     */
    // public function destroy(Wallpaper $wallpaper)
    // {
    //     Storage::delete($wallpaper->image_path);
    //     $wallpaper->delete();

    //     return redirect()->route('wallpaper.index')
    //                      ->with('success', 'Image deleted successfully.');
    // }
    public function destroy($id)
    {
        $wallpaper = Wallpaper::find($id);
        
        $wallpaper->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.wallpaper')
        ->with('success','wallpaper deleted successfully');
        
    }
}
