<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Http\Requests\Admin\StoreCountryRequest;


class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $country = Country::where('status', '!=', 2)->get();
        
        
        return view('admin.country.index', ['country' => $country]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.country.create');
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCountryRequest $request)
    {
        
        $country = Country::create([
            'title'       => $request->title,
            'title_ar'       => $request->title_ar,
            'title_rs'       => $request->title_rs,
            'priority' => (!empty($request->priority))?$request->priority:1,
            'status' => (isset($request->status))?1:0,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        
        return redirect(route('admin.country'));
    }
    
    
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $country = Country::find($id);
        
        return view('admin.country.edit',compact('country'));
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        
        
        $input = $request->all();

        $data= Country::find($id);
        $data->update([
           
            'title'       => $input['title'],
            'title_ar'       => $input['title_ar'],
            'title_rs'       => $input['title_rs'],
            'priority' => (!empty($input['priority']))?$input['priority']:1,
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
    
        return redirect()->route('admin.country')
        ->with('success','Country has been updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $country = Country::find($id);
        
        $country->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.country')
        ->with('success','Country deleted successfully');
        
    }
    
}