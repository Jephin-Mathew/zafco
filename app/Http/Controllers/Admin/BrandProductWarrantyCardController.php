<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Product;
use App\Models\BrandProductWarrantyCard;
use App\Http\Requests\Admin\StoreBrandProductWarrantyCardRequest;
use App\Models\Country;
use App\Http\Requests\Admin\UpdateBrandProductWarrantyCardRequest;


class BrandProductWarrantyCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = BrandProductWarrantyCard::where('status', '!=', 2)->get();
        
        return view('admin.brand-product-warranty-card.index', ['list' => $list]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::where('status', '!=', 2)->get();
        
        $products = Product::where('status', '!=', 2)->get();
        
        $country = Country::where('status', '!=', 2)->get();
        
        $brandList = [];
        
        foreach($brands as $brandItem){
            $brandList[$brandItem['id']] = $brandItem['title'];
        }
        
        
        $productList = [];
        
        foreach($products as $productItem){
            $productList[$productItem['id']] = $productItem['title'];
        }
        
        $countryList = [];
        
        foreach($country as $countryItem){
            $countryList[$countryItem['id']] = $countryItem['title'];
        }
        
        return view('admin.brand-product-warranty-card.create', ['brandList' => $brandList, 'productList' => $productList, 'countryList' => $countryList]);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBrandProductWarrantyCardRequest $request)
    {
        
        $data = BrandProductWarrantyCard::create([
            'country_id'=> $request->country_id,
            'brand_id'       => $request->brand_id,
            'product_id'       => $request->product_id,
            'status' => (isset($request->status))?1:0,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        if ($request->file('filename')) {
            $this->storeAttachment('filename', $request, $data);
        }
        
        return redirect(route('admin.brand-product-warranty-card'));
    }
    
    
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $data = BrandProductWarrantyCard::find($id);
        
        
        $brands = Brand::where('status', '!=', 2)->get();
        
        $products = Product::where('status', '!=', 2)->get();
        
        $country = Country::where('status', '!=', 2)->get();
        
        
        $brandList = [];
        
        foreach($brands as $brandItem){
            $brandList[$brandItem['id']] = $brandItem['title'];
        }
        
        
        $productList = [];
        
        foreach($products as $productItem){
            $productList[$productItem['id']] = $productItem['title'];
        }
        
        $countryList = [];
        
        foreach($country as $countryItem){
            $countryList[$countryItem['id']] = $countryItem['title'];
        }
        
        
        
        return view('admin.brand-product-warranty-card.edit',['data' => $data, 'brandList' => $brandList, 'productList' => $productList, 'countryList' => $countryList]);
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, UpdateBrandProductWarrantyCardRequest $request)
    {
        
        
        $input = $request->all();

        $data= BrandProductWarrantyCard::find($id);
        
        $data->update([
            'country_id'=> $request->country_id,
            'brand_id'       => $input['brand_id'],
            'product_id'       => $input['product_id'],
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
        
        if (!empty($input['filename'])) {
            $this->updateAttachment('filename', $input['filename'], $data);
        }
        
        
        return redirect()->route('admin.brand-product-warranty-card')
        ->with('success','Catalogue has been updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = BrandProductWarrantyCard::find($id);
        
        $data->delete();
        
        return redirect()->route('admin.brand-product-warranty-card')
        ->with('success','Catalogue deleted successfully');
        
    }
    
   
    protected function storeAttachment($attribute, $request, $homeBanner)
    {
        $ext      = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = str::random(25);
        $path     = "brand_product_warranty_card/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "brand_product_warranty_card/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
}