<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\News;


class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $list = News::where('status', '!=', 2)->get();
        
        
        return view('admin.news.index', ['list' => $list]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.news.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNewsRequest $request)
    {
        $banner = News::create([
            'title'       => $request->title,
            'slug'       => $request->slug,
            'title_ar'       => $request->title_ar,
            'short_description' => $request->short_description,
            'short_description_ar' => $request->short_description_ar,
            'banner_title' => $request->banner_title,
            'banner_title_ar' => $request->banner_title_ar,
            'description' => $request->description,
            'description_ar' => $request->description_ar,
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
        
        if ($request->file('banner')) {
            $this->storeAttachment('banner', $request, $banner);
        }
        
        if ($request->file('banner_ar')) {
            $this->storeAttachment('banner_ar', $request, $banner);
        }
        
        return redirect(route('admin.news'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $data = News::find($id);
        
        return view('admin.news.edit',compact('data'));
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, UpdateNewsRequest $request)
    {
        
        $input = $request->all();

        $news = News::find($id);
        $news->update([
            'title' => $input['title'],
            'slug' => $input['slug'],
            'title_ar' => $input['title_ar'],
            'short_description' => $input['short_description'],
            'short_description_ar' => $input['short_description_ar'],
            'banner_title' => $input['banner_title'],
            'banner_title_ar' => $input['banner_title_ar'],
            'description' => $input['description'],
            'description_ar' => $input['description_ar'],
            'priority' => $input['priority'],
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
        if (!empty($input['thumbnail_image'])) {
            $this->updateAttachment('thumbnail_image', $input['thumbnail_image'], $news);
        }
        
        if (!empty($input['thumbnail_image_ar'])) {
            $this->updateAttachment('thumbnail_image_ar', $input['thumbnail_image_ar'], $news);
        }
        
        if (!empty($input['banner'])) {
            $this->updateAttachment('banner', $input['banner'], $news);
        }
        
        if (!empty($input['banner_ar'])) {
            $this->updateAttachment('banner_ar', $input['banner_ar'], $news);
        }
        
        return redirect()->route('admin.news')
                    ->with('success','News updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $homeBanner = News::find($id);
        
        $homeBanner->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.news')
        ->with('success','News deleted successfully');
        
    }
    
    protected function storeAttachment($attribute, $request, $homeBanner)
    {
        $ext      = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = str::random(25);
        $path     = "news/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "news/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
}