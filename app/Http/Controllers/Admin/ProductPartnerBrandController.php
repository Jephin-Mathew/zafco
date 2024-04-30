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
use App\Models\ProductOurBrand;
use App\Models\Product;
use App\Http\Requests\Admin\StoreProductOurBrandRequest;
use App\Models\ProductPartnerBrand;
use App\Http\Requests\Admin\StoreProductPartnerBrandRequest;


class ProductPartnerBrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = ProductPartnerBrand::get();
        
        return view('admin.product-partner-brand.index', ['list' => $list]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::where('status', '!=', 2)->get();
        
        $products = Product::where('status', '!=', 2)->get();
        
        $brandList = [];
        
        foreach($brands as $brandItem){
            $brandList[$brandItem['id']] = $brandItem['title'];
        }
        
        
        $productList = [];
        
        foreach($products as $productItem){
            $productList[$productItem['id']] = $productItem['title'];
        }
        
        return view('admin.product-partner-brand.create', ['brandList' => $brandList, 'productList' => $productList]);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductPartnerBrandRequest $request)
    {
        
        $result = ProductPartnerBrand::create([
            'brand_id'       => $request->brand_id,
            'product_id'       => $request->product_id,
            'priority' => (!empty($request->priority))?$request->priority:1,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        
        
        return redirect(route('admin.product-partner-brand'));
    }
    
    
    
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = ProductPartnerBrand::find($id);
        
        $data->delete();
        
        return redirect()->route('admin.product-partner-brand')
        ->with('success','Deleted successfully');
        
    }
    
   
    
}