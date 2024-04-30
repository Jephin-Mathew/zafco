<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreValueRequest;
use App\Http\Requests\Admin\UpdateValueRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Value;


class ValueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Value::where('status', '!=', 2)->get();
        
        
        return view('admin.value.index', ['list' => $list]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.value.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreValueRequest $request)
    {
        
        $Value = Value::create([
            'title'       => $request->title,
            'title_ar'       => $request->title_ar,
            'description'       => $request->description,
            'description_ar'       => $request->description_ar,
            
            'priority' => (!empty($request->priority))?$request->priority:1,
            'status' => (isset($request->status))?1:0,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        
        if ($request->file('image')) {
            $this->storeAttachment('image', $request, $Value);
        }
        
        if ($request->file('image_ar')) {
            $this->storeAttachment('image_ar', $request, $Value);
        }
        
        
        return redirect(route('admin.value'));
    }
    
    
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $data = Value::find($id);
        
        return view('admin.value.edit',compact('data'));
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        
        
        $input = $request->all();

        $data= Value::find($id);
        $data->update([
           
            'title'       => $input['title'],
            'title_ar'       => $input['title_ar'],
            'description'       => $input['description'],
            'description_ar'       => $input['description_ar'],
            'priority' => (!empty($input['priority']))?$input['priority']:1,
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
    
        
        if (!empty($input['image'])) {
            $this->updateAttachment('image', $input['image'], $data);
        }
        
        if (!empty($input['image_ar'])) {
            $this->updateAttachment('image_ar', $input['image_ar'], $data);
        }
        
        return redirect()->route('admin.value')
        ->with('success','Value has been updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $homeBanner = Value::find($id);
        
        $homeBanner->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.value')
        ->with('success','Value deleted successfully');
        
    }
    
    protected function storeAttachment($attribute, $request, $homeBanner)
    {
        $ext      = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = str::random(25);
        $path     = "value/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "value/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
}