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


class AboutusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $data = Aboutus::find(1);
        
        
        return view('admin.aboutus.index', ['data' => $data]);
        
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store($id, StoreAboutusRequest $request)
    {
     
        $input = $request->all();

        $data = Aboutus::find($id);
        
        $data->update([
            'title' => $input['title'],
            'title_ar' => $input['title_ar'],
            'title_rs' => $input['title_rs'],
            'short_description' => $input['short_description'],
            'short_description_ar' => $input['short_description_ar'],
            'short_description_rs' => $input['short_description_rs'],
            'description' => $input['description'],
            'description_ar' => $input['description_ar'],
            'description_rs' => $input['description_rs'],
            'description_one' => $input['description_one'],
            'description_one_ar' => $input['description_one_ar'],
            'description_one_rs' => $input['description_one_rs'],
            'description_two' => $input['description_two'],
            'description_two_ar' => $input['description_two_ar'],
            'description_two_rs' => $input['description_two_rs'],
            'description_three' => $input['description_three'],
            'description_three_ar' => $input['description_three_ar'],
            'description_three_rs' => $input['description_three_rs'],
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
        
        if (!empty($input['image_two'])) {
            $this->updateAttachment('image_two', $input['image_two'], $data);
        }
        
        if (!empty($input['image_two_ar'])) {
            $this->updateAttachment('image_two_ar', $input['image_two_ar'], $data);
        }
        if (!empty($input['image_two_rs'])) {
            $this->updateAttachment('image_two_rs', $input['image_two_rs'], $data);
        }
        
        return redirect()->route('admin.aboutus')
                    ->with('success','Blog Aboutus updated successfully');
        
    }
    
     
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "aboutus/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
}