<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJobOpeningRequest;
use App\Http\Requests\Admin\UpdateJobOpeningRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\JobOpening;
use App\Models\JobModel;


class JobOpeningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $list = JobOpening::where('status', '!=', 2)->get();
        
        
        return view('admin.jobopening.index', ['list' => $list]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.jobopening.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreJobOpeningRequest $request)
    {
        $banner = JobOpening::create([
            'title'       => $request->title,
            'slug'       => $request->slug,
            'title_ar'       => $request->title_ar,
            'short_description' => $request->short_description,
            'short_description_ar' => $request->short_description_ar,
            'description' => $request->description,
            'description_ar' => $request->description_ar,

            'sub_title' => $request->sub_title,
            'sub_title_ar' => $request->sub_title_ar,
            'about_team' => $request->about_team,
            'about_team_ar' => $request->about_team_ar,
            'requirement' => $request->requirement,
            'requirement_ar' => $request->requirement_ar,
            
            'benefits' => $request->benefits,
            'benefits_ar' => $request->benefits_ar,
            
            'priority' => (!empty($request->priority))?$request->priority:1,
            'status' => (isset($request->status))?1:0,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        
        
        return redirect(route('admin.job-opening'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $data = JobOpening::find($id);
        
        return view('admin.jobopening.edit',compact('data'));
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, UpdateJobOpeningRequest $request)
    {
        
        $input = $request->all();

        $jobopening = JobOpening::find($id);
        $jobopening->update([
            'title' => $input['title'],
            'slug' => $input['slug'],
            'title_ar' => $input['title_ar'],
            
            'sub_title' => $input['sub_title'],
            'sub_title_ar' => $input['sub_title_ar'],
            
            'short_description' => $input['short_description'],
            'short_description_ar' => $input['short_description_ar'],
            'description' => $input['description'],
            'description_ar' => $input['description_ar'],

            'requirement' => $input['requirement'],
            'requirement_ar' => $input['requirement_ar'],
            
            
            'benefits' => $input['benefits'],
            'benefits_ar' => $input['benefits_ar'],
            
            
            'about_team' => $input['about_team'],
            'about_team_ar' => $input['about_team_ar'],
            
            
            
            'priority' => $input['priority'],
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
       
        
        return redirect()->route('admin.job-opening')
                    ->with('success','JobOpening updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $homeBanner = JobOpening::find($id);
        
        $homeBanner->update([
            'status'       => 2,
        ]);
        
          return back()->with('success','Job details deleted successfully');
        
    }
    
    protected function storeAttachment($attribute, $request, $homeBanner)
    {
        $ext      = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = str::random(25);
        $path     = "jobopening/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "jobopening/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }

    public function application()
    {
        $list = JobModel::all();
        
        
        return view('admin.jobopening.applications', ['list' => $list]);
    }

    public function download($id)
    {
        $temp= JobModel::find($id);

       return response()->download(public_path('uploads/jobopening/'.$temp->resume));
    
    }
    
}