<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogRequest;
use App\Http\Requests\Admin\UpdateBlogRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Eventimg;
use Illuminate\Support\Facades\DB;


class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $list = Event::where('status', '!=', 2)->get();
        
        
        return view('admin.event.index', ['list' => $list]);
        
    }
    
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.event.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'banner' => 'required|image|mimes:jpeg,webp,png,jpg,gif',
            'thumbnail_image' => 'required|image|mimes:jpeg,webp,png,jpg,gif'// Adjust the max size as needed
          
           ]);
        $isChecked =$request->featured;
        if($isChecked=='on')
        {
            $d=Event::where('featured',1)->where('status',1)->first();
            if ($d!=null) {
                return redirect()->back()->with('error','Only one post can be featured at a time. Post titled '.$d->title.' is alredy in featured slot');
            } 
            
        }
       
      


        
        $banner = Event::create([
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
            'youtubeurl' => $request->youtubeurl,
            'loc' => $request->loc,
            'locar' => $request->locar,
            'description_ar' => $request->description_ar,
            'description_rs' => $request->description_rs,
            'priority' => (!empty($request->priority))?$request->priority:1,
            'status' => (isset($request->status))?1:0,
            'featured' => (isset($request->featured))?1:0,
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
        
        return redirect(route('admin.event'));
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Event $homeBanner)
    {
        die("s");
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $data = Event::find($id);
        
        return view('admin.event.edit',compact('data'));
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id,Request $request)
    {
        
        $input = $request->all();

        $blog = Event::find($id);
        $isChecked =$request->featured;
       
        if($isChecked=='on')
        {
            $d=Event::where('featured',1)->where('status',1)->first();
            if ($d!=null > 0 && $d->id!=$id) {
                return redirect()->back()->with('error','Only one post can be featured at a time. Post titled '.$d->title.' is alredy in featured slot');
            } 
            
        }

        if($isChecked=='on')
        {
            $f=1;
            
        }
        else{
            $f=0;
        }
       
        
        $blog->update([
            'title' => $input['title'],
            'slug' => $input['slug'],
            'title_ar' => $input['title_ar'],
            'title_rs' => $input['title_rs'],
            'short_description' => $input['short_description'],
            'short_description_ar' => $input['short_description_ar'],
            'short_description_rs' => $input['short_description_rs'],
            'description' => $input['description'],
            'youtubeurl' =>  $input['youtubeurl'],
            'loc' => $input['loc'],
            'locar' => $input['locar'],
            'description_ar' => $input['description_ar'],
            'description_rs' => $input['description_rs'],
            'priority' => $input['priority'],
            'status' => (isset($input['status']))?1:0,
            'featured' => $f,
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
        
        return redirect()->route('admin.event')
                    ->with('success','Event updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $homeBanner = Event::find($id);
        
        $homeBanner->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.event')
        ->with('success','Event deleted successfully');
        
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



    public function imgupload($id)
    {
        $list = DB::table('event_img')->select('id','img')->where('event',$id)->where('status',0)->get();

       return view('admin.event.img',["eventid"=>$id,"list"=>$list]);
    }


    public function storeimg(Request $request)
    {
     
      


  
   $request->validate([
    //'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'// Adjust the max size as needed
    'eventid' => 'required', // Adjust validation rules as needed
   ]);
   
        $file = $request->file('img');
      
       
       
    
        if ($file) {
          
            
               
               
                $ext = $file->getClientOriginalExtension();
              
                if (in_array($ext, ['jpeg', 'webp','png', 'jpg', 'gif'])) {
                  
                    $banner = Eventimg::create([
                        'event' => $request->eventid,
                        'status' => $request->filled('status') ? 1 : 0,
                    ]);
    
                    
                    $ext =  $ext = $file->getClientOriginalExtension();
                  
                   
                    $filename = str::random(25);
                    $path     = "blog/{$filename}.{$file->getClientOriginalExtension()}";
                
                    Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));
                    $banner->update(['img' => $path]);
    
                    return redirect()->back()->with('success', 'Image uploaded successfully.');
                } else {
                    return redirect()->back()->with('error', 'Invalid file format. Please upload a JPEG, PNG, JPG, or GIF.');
                }
            
        } else {
            return redirect()->back()->with('error', 'Please upload a file.')->withInput();
        }
    }


    public function destroyimg($id)
    {
        $homeBanner = Eventimg::find($id);
        
        $homeBanner->update([
            'status'       => 1,
        ]);
        
        return redirect()->back()->with('success','Image deleted');
        
    }
    
}