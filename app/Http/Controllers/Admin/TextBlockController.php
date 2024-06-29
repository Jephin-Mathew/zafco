<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTextBlockRequest;
use App\Http\Requests\Admin\UpdateTextBlockRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Textblock;
use Illuminate\Support\Facades\DB;

class TextBlockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $list = Textblock::get();
        
        
        return view('admin.textblock.index', ['list' => $list]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.textblock.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTextBlockRequest $request)
    {
        $banner = Textblock::create([
            'section'       => $request->section,
            'title'       => $request->title,
            'title_ar'       => $request->title_ar,
            'title_rs'       => $request->title_rs,
            'description' => $request->description,
            'description_ar' => $request->description_ar,
            'description_rs' => $request->description_rs,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        if ($request->file('image')) {
            $this->storeAttachment('image', $request, $banner);
        }
        
        if ($request->file('image_ar')) {
            $this->storeAttachment('image_ar', $request, $banner);
        }
        if ($request->file('image_rs')) {
            $this->storeAttachment('image_rs', $request, $banner);
        }
        
        return redirect(route('admin.textblock'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $data = Textblock::find($id);
        
        return view('admin.textblock.edit',compact('data'));
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, UpdateTextBlockRequest $request)
    {
        
        $input = $request->all();

        $homeBanner = Textblock::find($id);
        
        $homeBanner->update([
            'section'       => $input['section'],
            'title'       => $input['title'],
            'title_ar'       => $input['title_ar'],
            'title_rs'       => $input['title_rs'],
            'description' => $input['description'],
            'description_ar' => $input['description_ar'],
            'description_rs' => $input['description_rs'],
            'updated_at' => time(),
            
        ]);
        
        
        if (!empty($input['image'])) {
            $this->updateAttachment('image', $input['image'], $homeBanner);
        }
        
        if (!empty($input['image_ar'])) {
            $this->updateAttachment('image_ar', $input['image_ar'], $homeBanner);
        }
        if (!empty($input['image_rs'])) {
            $this->updateAttachment('image_rs', $input['image_rs'], $homeBanner);
        }
        
        return redirect()->route('admin.textblock')
        ->with('success','Textblock updated successfully');
        
    }
    
   
    protected function storeAttachment($attribute, $request, $homeBanner)
    {
        $ext      = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = str::random(25);
        $path     = "textblock/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "textblock/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    

    public function addprivacy()
    {
        $data = DB::table('privacy')->first();
        return view('admin.privacy.index',['data'=>$data]);
    }
    
    public function privacystore($id, Request $request)
    {
     
        $input = $request->all();

        
        $d1=$input['description'];
        $d2=$input['description_ar'];
        $d3=$input['description_rs'];
           
            
       
        DB::update('update privacy set description = ? , description_ar=? , description_rs=? where id = ?',[$d1,$d2,$d3,$id]);
        return redirect()->route('admin.addprivacy')
        ->with('success','Privacy policy updated successfully');
    }
    
}