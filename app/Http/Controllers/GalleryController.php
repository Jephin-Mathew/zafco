<?php

namespace App\Http\Controllers;

use App\Models\Wallpaper;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $wallpapers = Wallpaper::paginate(12); 
        return view('website.wallpaper', compact('wallpapers'));
    }

    public function download($id)
    {
        $wallpaper = Wallpaper::findOrFail($id);
        $filePath = public_path('images/' . $wallpaper->image);

        return response()->download($filePath);
    }
}
