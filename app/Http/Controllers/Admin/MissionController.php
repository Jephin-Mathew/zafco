<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogRequest;
use App\Http\Requests\Admin\UpdateBlogRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Aboutus;
use App\Http\Requests\Admin\StoreAboutusRequest;
use App\Models\Mission;
use App\Http\Requests\Admin\StoreMissionRequest;


class MissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $data = Mission::find(1);
        
        
        return view('admin.mission.index', ['data' => $data]);
        
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store($id, StoreMissionRequest $request)
    {
     
        $input = $request->all();

        $data = Mission::find($id);
        
        $data->update([
            'title' => $input['title'],
            'title_ar' => $input['title_ar'],
            'short_description' => $input['short_description'],
            'short_description_ar' => $input['short_description_ar'],
            'description' => $input['description'],
            'description_ar' => $input['description_ar'],
            'description_two' => $input['description_two'],
            'description_two_ar' => $input['description_two_ar'],
            'updated_at' => time(),
            
        ]);
        
        if (!empty($input['image'])) {
            $this->updateAttachment('image', $input['image'], $data);
        }
        
        if (!empty($input['image_ar'])) {
            $this->updateAttachment('image_ar', $input['image_ar'], $data);
        }
        
        if (!empty($input['image_two'])) {
            $this->updateAttachment('image_two', $input['image_two'], $data);
        }
        
        if (!empty($input['image_two_ar'])) {
            $this->updateAttachment('image_two_ar', $input['image_two_ar'], $data);
        }
        
        return redirect()->route('admin.mission')
                    ->with('success','Mission updated successfully');
        
    }
    
     
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "mission/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
}