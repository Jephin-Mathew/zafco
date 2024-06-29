<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBrandRequest;
use App\Http\Requests\Admin\UpdateBrandRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\BrandFaq;
use App\Http\Requests\Admin\StoreBrandFaqRequest;
use App\Models\BrandCatalogue;
use App\Models\BrandProductCatalogueRequest;
use App\Http\Requests\Admin\StoreBrandCatalogueRequest;


class BrandCatalogueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = BrandCatalogue::where('status', '!=', 2)->get();
        
        return view('admin.brand-catalogue.index', ['list' => $list]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::where('status', '!=', 2)->get();
        
       
        $brandList = [];
        
        foreach($brands as $brandItem){
            $brandList[$brandItem['id']] = $brandItem['title'];
        }
        
        
        return view('admin.brand-catalogue.create', ['brandList' => $brandList]);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBrandCatalogueRequest $request)
    {
        
        $data = BrandCatalogue::create([
            'brand_id'       => $request->brand_id,
            'title'       => $request->title,
            'title_ar'       => $request->title_ar,
            'title_rs'       => $request->title_rs,
            
            'priority' => (!empty($request->priority))?$request->priority:1,
            'status' => (isset($request->status))?1:0,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        if ($request->file('thumbnail_image')) {
            $this->storeAttachment('thumbnail_image', $request, $data);
        }
        
        if ($request->file('thumbnail_image_ar')) {
            $this->storeAttachment('thumbnail_image_ar', $request, $data);
        }
        
        if ($request->file('thumbnail_image_rs')) {
            $this->storeAttachment('thumbnail_image_rs', $request, $data);
        }
        
        if ($request->file('filename')) {
            $this->storeAttachment('filename', $request, $data);
        }
        
        return redirect(route('admin.brand-catalogue'));
    }
    
    
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $data = BrandCatalogue::find($id);
        
        $brands = Brand::where('status', '!=', 2)->get();
        
        $brandList = [];
        
        foreach($brands as $brandItem){
            $brandList[$brandItem['id']] = $brandItem['title'];
        }
        
        return view('admin.brand-catalogue.edit',['data' => $data, 'brandList' => $brandList]);
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        
        
        $input = $request->all();

        $data= BrandCatalogue::find($id);
        
        $data->update([
            'brand_id'       => $input['brand_id'],
            'title'       => $input['title'],
            'title_ar'       => $input['title_ar'],
            'title_rs'       => $input['title_rs'],
            'priority' => (!empty($input['priority']))?$input['priority']:1,
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
        
        if (!empty($input['thumbnail_image'])) {
            $this->updateAttachment('thumbnail_image', $input['thumbnail_image'], $data);
        }
        
        
        if (!empty($input['thumbnail_image_ar'])) {
            $this->updateAttachment('thumbnail_image_ar', $input['thumbnail_image_ar'], $data);
        }
        
        if (!empty($input['thumbnail_image_rs'])) {
            $this->updateAttachment('thumbnail_image_rs', $input['thumbnail_image_rs'], $data);
        }
        
        if (!empty($input['filename'])) {
            $this->updateAttachment('filename', $input['filename'], $data);
        }
        
        return redirect()->route('admin.brand-catalogue')
        ->with('success','Catalogue has been updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = BrandCatalogue::find($id);
        
        $data->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.brand-catalogue')
        ->with('success','Catalogue deleted successfully');
        
    }
    
   
    protected function storeAttachment($attribute, $request, $homeBanner)
    {
        $ext      = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = str::random(25);
        $path     = "catalogue/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "catalogue/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }



    public function down()
    {
        $list = BrandProductCatalogueRequest::where('status', '!=', 2)->get();
        
        return view('admin.brand-catalogue.down', ['list' => $list]);
        
    }
    public function destroydown($id)
    {
        $data = BrandProductCatalogueRequest::find($id);
        
        $data->update([
            'status'       => 2,
        ]);
        
        return redirect()->back()
        ->with('success','download data deleted successfully');
        
    }
    
}