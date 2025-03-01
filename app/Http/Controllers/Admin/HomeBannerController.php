<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHomeBannerRequest;
use App\Http\Requests\Admin\UpdateHomeBannerRequest;
use App\Models\HomeBanner;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;


class HomeBannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $banners = HomeBanner::where('status', '!=', 2)->get();
        
        
        return view('admin.home-banner.index', ['banners' => $banners]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.home-banner.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHomeBannerRequest $request)
    {
        $banner = HomeBanner::create([
            'title'       => $request->title,
            'title_ar'       => $request->title_ar,
            'title_rs' => $request->title_rs,
            'short_description' => $request->short_description,
            'short_description_ar' => $request->short_description_ar,
            'short_description_rs' => $request->short_description_rs,
            'priority' => $request->priority,
            'status' => (isset($request->status))?1:0,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        if ($request->file('banner')) {
            $this->storeAttachment('banner', $request, $banner);
        }
        
        if ($request->file('banner_ar')) {
            $this->storeAttachment('banner_ar', $request, $banner);
        }
        if ($request->file('banner_rs')) {
            $this->storeAttachment('banner_rs', $request, $banner);
        }

        if ($request->hasFile('video')) {
            $request->validate([
                'video' => 'nullable|mimes:mp4,avi,mkv|max:102400', // Allow specific video formats
            ]);
        
            // Get the original name of the uploaded video
            $originalName = $request->file('video')->getClientOriginalName();
            $filename = time() . '_' . $originalName; // Make the filename unique
            $path = "videos/$filename";
        
            // Save the video in the public/videos folder
            $request->file('video')->move(public_path('videos'), $filename);
        
            // Save the relative path to the database
            $banner->update([
                'is_video'  => 1,
                'video_url' => $path,
            ]);
        }
        
        
        
        
        return redirect(route('admin.home-banner'));
    }
    
    /**
     * Display the specified resource.
     */
    public function show(HomeBanner $homeBanner)
    {
        die("s");
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $homeBanner = HomeBanner::find($id);
        
        return view('admin.home-banner.edit',compact('homeBanner'));
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, UpdateHomeBannerRequest $request)
    {
        
        $request->validate([
            'title' => 'nullable',
            'title_ar' => 'nullable',
            'title_rs' => 'nullable',
            'video' => 'nullable|mimes:mp4,avi,mkv|max:102400',
        ]);
        
        $input = $request->all();

        $homeBanner = HomeBanner::find($id);
        $homeBanner->update([
            'title'       => $input['title'],
            'title_ar'       => $input['title_ar'],
            'title_rs'        =>$input['title_rs'],
            'short_description' => $input['short_description'],
            'short_description_ar' => $input['short_description_ar'],
            'short_description_rs' => $input['short_description_rs'],
            'priority' => $input['priority'],
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
        
        if (!empty($input['banner'])) {
            $this->updateAttachment('banner', $input['banner'], $homeBanner);
        }
        
        if (!empty($input['banner_ar'])) {
            $this->updateAttachment('banner_ar', $input['banner_ar'], $homeBanner);
        }
        if (!empty($input['banner_rs'])) {
            $this->updateAttachment('banner_rs', $input['banner_rs'], $homeBanner);
        }

    // Handle video update if present
    if ($request->hasFile('video')) {
        $filename = time() . '_' . $request->file('video')->getClientOriginalName();
        $path = "videos/$filename";
        $request->file('video')->move(public_path('videos'), $filename);

        $homeBanner->update([
            'is_video' => 1,        // Mark as video
            'video_url' => $path,   // Save video path
        ]);
    } else {
        // If no video is uploaded, set the values to null or 0
        $homeBanner->update([
            'is_video' => 0,
            'video_url' => null,
        ]);
    }
        
        
        return redirect()->route('admin.home-banner')
        ->with('success','Home Banner updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $homeBanner = HomeBanner::find($id);
        
        $homeBanner->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.home-banner')
        ->with('success','Home Banner deleted successfully');
        
    }
    
    protected function storeAttachment($attribute, $request, $homeBanner)
    {
        $ext      = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = str::random(25);
        $path     = "home_banner/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "home_banner/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
}