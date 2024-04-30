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


class BrandFaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = BrandFaq::where('status', '!=', 2)->get();
        
        return view('admin.brand-faq.index', ['list' => $list]);
        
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
        
        
        return view('admin.brand-faq.create', ['brandList' => $brandList]);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBrandFaqRequest $request)
    {
        
        $brand = BrandFaq::create([
            'brand_id'       => $request->brand_id,
            'question'       => $request->question,
            'question_ar'       => $request->question_ar,
            'answer' => $request->answer,
            'answer_ar' => $request->answer_ar,
            
            'priority' => (!empty($request->priority))?$request->priority:1,
            'status' => (isset($request->status))?1:0,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        
        return redirect(route('admin.brand-faq'));
    }
    
    
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $data = BrandFaq::find($id);
        
        $brands = Brand::where('status', '!=', 2)->get();
        
        
        $brandList = [];
        
        foreach($brands as $brandItem){
            $brandList[$brandItem['id']] = $brandItem['title'];
        }
        
        
        return view('admin.brand-faq.edit',['data' => $data, 'brandList' => $brandList]);
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        
        
        $input = $request->all();

        $data= BrandFaq::find($id);
        
        $data->update([
            'brand_id'       => $input['brand_id'],
            'question'       => $input['question'],
            'question_ar'       => $input['question_ar'],
            'answer' => $input['answer'],
            'answer_ar' => $input['answer_ar'],
            'priority' => (!empty($input['priority']))?$input['priority']:1,
            
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
        return redirect()->route('admin.brand-faq')
        ->with('success','FAQ has been updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = BrandFaq::find($id);
        
        $data->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.brand-faq')
        ->with('success','FAQ deleted successfully');
        
    }
    
   
    
}