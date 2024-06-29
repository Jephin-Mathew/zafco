<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBrandRequest;
use App\Http\Requests\Admin\UpdateBrandRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Brand;


class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::where('status', '!=', 2)->get();
        
        
        return view('admin.brand.index', ['brands' => $brands]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brand.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBrandRequest $request)
    {
        
        $brand = Brand::create([
            'title'       => $request->title,
            'title_ar'       => $request->title_ar,
            'title_rs'       => $request->title_rs,
            'short_description' => $request->short_description,
            'short_description_ar' => $request->short_description_ar,
            'short_description_rs' => $request->short_description_rs,
            'description' => $request->description,
            'description_ar' => $request->description_ar,
            'description_rs' => $request->description_rs,
            
            
            'highlight_one_title' => $request->highlight_one_title,
            'highlight_one_title_ar' => $request->highlight_one_title_ar,
            'highlight_one_title_rs' => $request->highlight_one_title_rs,
            'highlight_one' => $request->highlight_one,
            'highlight_one_ar' => $request->highlight_one_ar,
            'highlight_one_rs' => $request->highlight_one_rs,
            
            
            'highlight_two_title' => $request->highlight_two_title,
            'highlight_two_title_ar' => $request->highlight_two_title_ar,
            'highlight_two_title_rs' => $request->highlight_two_title_rs,
            'highlight_two' => $request->highlight_two,
            'highlight_two_ar' => $request->highlight_two_ar,
            'highlight_two_rs' => $request->highlight_two_rs,
            
            'highlight_three_title' => $request->highlight_three_title,
            'highlight_three_title_ar' => $request->highlight_three_title_ar,
            'highlight_three_title_rs' => $request->highlight_three_title_rs,
            'highlight_three' => $request->highlight_three,
            'highlight_three_ar' => $request->highlight_three_ar,
            'highlight_three_rs' => $request->highlight_three_rs,
            
            'highlight_four_title' => $request->highlight_four_title,
            'highlight_four_title_ar' => $request->highlight_four_title_ar,
            'highlight_four_title_rs' => $request->highlight_four_title_rs,
            'highlight_four' => $request->highlight_four,
            'highlight_four_ar' => $request->highlight_four_ar,
            'highlight_four_rs' => $request->highlight_four_rs,
            
            'site_url' => $request->site_url,
            'priority' => (!empty($request->priority))?$request->priority:1,
            'status' => (isset($request->status))?1:0,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        if ($request->file('banner')) {
            $this->storeAttachment('banner', $request, $brand);
        }
        
        if ($request->file('banner_ar')) {
            $this->storeAttachment('banner_ar', $request, $brand);
        }
        if ($request->file('banner_rs')) {
            $this->storeAttachment('banner_rs', $request, $brand);
        }
        
        
        if ($request->file('image')) {
            $this->storeAttachment('image', $request, $brand);
        }
        
        if ($request->file('image_ar')) {
            $this->storeAttachment('image_ar', $request, $brand);
        }
        if ($request->file('image_rs')) {
            $this->storeAttachment('image_rs', $request, $brand);
        }
        
        
        if ($request->file('banner_two')) {
            $this->storeAttachment('banner_two', $request, $brand);
        }
        
        if ($request->file('banner_two_ar')) {
            $this->storeAttachment('banner_two_ar', $request, $brand);
        }
        if ($request->file('banner_two_rs')) {
            $this->storeAttachment('banner_two_rs', $request, $brand);
        }
        
        return redirect(route('admin.brand'));
    }
    
    
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $brand = Brand::find($id);
        
        return view('admin.brand.edit',compact('brand'));
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        
        
        $input = $request->all();

        $data= Brand::find($id);
        $data->update([
           
            'title'       => $input['title'],
            'title_ar'       => $input['title_ar'],
            'title_rs'       => $input['title_rs'],
            'short_description' => $input['short_description'],
            'short_description_ar' => $input['short_description_ar'],
            'short_description_rs' => $input['short_description_rs'],
          
            'description' => $input['description'],
            'description_ar' => $input['description_ar'],
            'description_rs' => $input['description_rs'],
            
            
                'highlight_one_title' => $input['highlight_one_title'],
            'highlight_one_title_ar' => $input['highlight_one_title_ar'],
            'highlight_one_title_rs' => $input['highlight_one_title_rs'],
                    'highlight_one' => $input['highlight_one'],
            'highlight_one_ar' => $input['highlight_one_ar'],
            'highlight_one_rs' => $input['highlight_one_rs'],
            
            
                        'highlight_two_title' => $input['highlight_two_title'],
            'highlight_two_title_ar' => $input['highlight_two_title_ar'],
            'highlight_two_title_rs' => $input['highlight_two_title_rs'],
                            'highlight_two' => $input['highlight_two'],
            'highlight_two_ar' => $input['highlight_two_ar'],
            'highlight_two_rs' => $input['highlight_two_rs'],
            
                                'highlight_three_title' => $input['highlight_three_title'],
            'highlight_three_title_ar' => $input['highlight_three_title_ar'],
            'highlight_three_title_rs' => $input['highlight_three_title_rs'],
                                    'highlight_three' => $input['highlight_three'],
            'highlight_three_ar' => $input['highlight_three_ar'],
            'highlight_three_rs' => $input['highlight_three_rs'],
            
                                        'highlight_four_title' => $input['highlight_four_title'],
            'highlight_four_title_ar' => $input['highlight_four_title_ar'],
            'highlight_four_title_rs' => $input['highlight_four_title_rs'],
                                            'highlight_four' => $input['highlight_four'],
            'highlight_four_ar' => $input['highlight_four_ar'],
            'highlight_four_rs' => $input['highlight_four_rs'],
            
            'site_url' => $input['site_url'],
            
            
            'priority' => $input['priority'],
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
    
        
        if (!empty($input['image'])) {
            $this->updateAttachment('image', $input['image'], $data);
        }
        
        if (!empty($input['image_ar'])) {
            $this->updateAttachment('image_ar', $input['image_ar'], $data);
        }
        if (!empty($input['image_rs'])) {
            $this->updateAttachment('image_rs', $input['image_rs'], $data);
        }
        
        if (!empty($input['banner'])) {
            $this->updateAttachment('banner', $input['banner'], $data);
        }
        
        if (!empty($input['banner_ar'])) {
            $this->updateAttachment('banner_ar', $input['banner_ar'], $data);
        }
        if (!empty($input['banner_rs'])) {
            $this->updateAttachment('banner_rs', $input['banner_rs'], $data);
        }
        
        if (!empty($input['banner_two'])) {
            $this->updateAttachment('banner_two', $input['banner_two'], $data);
        }
        
        if (!empty($input['banner_two_ar'])) {
            $this->updateAttachment('banner_two_ar', $input['banner_two_ar'], $data);
        }
        if (!empty($input['banner_two_rs'])) {
            $this->updateAttachment('banner_two_rs', $input['banner_two_rs'], $data);
        }
        
        
        return redirect()->route('admin.brand')
        ->with('success','Brand has been updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $homeBanner = Brand::find($id);
        
        $homeBanner->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.brand')
        ->with('success','Brand deleted successfully');
        
    }
    
    protected function storeAttachment($attribute, $request, $homeBanner)
    {
        $ext      = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = str::random(25);
        $path     = "brand/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "brand/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
}