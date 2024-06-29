<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogRequest;
use App\Http\Requests\Admin\UpdateBlogRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Blog;


class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $list = Blog::where('status', '!=', 2)->get();
        
        
        return view('admin.blog.index', ['list' => $list]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blog.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogRequest $request)
    {
        $banner = Blog::create([
            'title'       => $request->title,
            'slug'       => $request->slug,
            'title_ar'       => $request->title_ar,
            'title_rs'       => $request->title_rs,
            'short_description' => $request->short_description,
            'short_description_ar' => $request->short_description_ar,
            'short_description_rs' => $request->short_description_rs,
            'banner_title' => $request->banner_title,
            'banner_title_ar' => $request->banner_title_ar,
            'banner_title_rs' => $request->banner_title_rs,
            'description' => $request->description,
            'description_ar' => $request->description_ar,
            'description_rs' => $request->description_rs,
            'priority' => (!empty($request->priority))?$request->priority:1,
            'status' => (isset($request->status))?1:0,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        
        if ($request->file('thumbnail_image')) {
            $this->storeAttachment('thumbnail_image', $request, $banner);
        }
        
        if ($request->file('thumbnail_image_ar')) {
            $this->storeAttachment('thumbnail_image_ar', $request, $banner);
        }
        if ($request->file('thumbnail_image_rs')) {
            $this->storeAttachment('thumbnail_image_rs', $request, $banner);
        }
        
        if ($request->file('banner')) {
            $this->storeAttachment('banner', $request, $banner);
        }
        
        if ($request->file('banner_ar')) {
            $this->storeAttachment('banner_ar', $request, $banner);
        }
        if ($request->file('banner_rs')) {
            $this->storeAttachment('banner_rs', $request, $banner);
        }
        
        return redirect(route('admin.blog'));
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Blog $homeBanner)
    {
        die("s");
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $data = Blog::find($id);
        
        return view('admin.blog.edit',compact('data'));
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, UpdateBlogRequest $request)
    {
        
        $input = $request->all();

        $blog = Blog::find($id);
        $blog->update([
            'title' => $input['title'],
            'slug' => $input['slug'],
            'title_ar' => $input['title_ar'],
            'title_rs' => $input['title_rs'],
            'short_description' => $input['short_description'],
            'short_description_ar' => $input['short_description_ar'],
            'short_description_rs' => $input['short_description_rs'],
            'banner_title' => $input['banner_title'],
            'banner_title_ar' => $input['banner_title_ar'],
            'banner_title_rs' => $input['banner_title_rs'],
            'description' => $input['description'],
            'description_ar' => $input['description_ar'],
            'description_rs' => $input['description_rs'],
            'priority' => $input['priority'],
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
        if (!empty($input['thumbnail_image'])) {
            $this->updateAttachment('thumbnail_image', $input['thumbnail_image'], $blog);
        }
        
        if (!empty($input['thumbnail_image_ar'])) {
            $this->updateAttachment('thumbnail_image_ar', $input['thumbnail_image_ar'], $blog);
        }
        if (!empty($input['thumbnail_image_rs'])) {
            $this->updateAttachment('thumbnail_image_rs', $input['thumbnail_image_rs'], $blog);
        }
        
        if (!empty($input['banner'])) {
            $this->updateAttachment('banner', $input['banner'], $blog);
        }
        
        if (!empty($input['banner_ar'])) {
            $this->updateAttachment('banner_ar', $input['banner_ar'], $blog);
        }
        if (!empty($input['banner_rs'])) {
            $this->updateAttachment('banner_rs', $input['banner_rs'], $blog);
        }
        
        return redirect()->route('admin.blog')
                    ->with('success','Blog updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $homeBanner = Blog::find($id);
        
        $homeBanner->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.blog')
        ->with('success','Blog deleted successfully');
        
    }
    
    protected function storeAttachment($attribute, $request, $homeBanner)
    {
        $ext      = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = str::random(25);
        $path     = "blog/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "blog/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
}