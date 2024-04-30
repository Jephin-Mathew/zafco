<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\HomeBanner;
use App\Models\Textblock;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Blog;
use Illuminate\Support\Facades\DB;
use App\Models\BrandProductCatalogueRequest;
use App\Http\Requests\StoreBrandProductCatalogueRequest;
use App\Models\BrandProductCatalogue;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    
    
    public function getBrandByProductId(Request $request){
        
        $product_id = $request->product_id;
        
        
        
        $brandList = Brand::select("brands.*")
        ->join("brand_product_catalogue","brands.id","=","brand_product_catalogue.brand_id")
        ->where("brand_product_catalogue.product_id", "=", $product_id)
        ->get();
        
        $brand_dropdown = "<option selected='' disabled=''>-- Select Brands --</option>";
        
        foreach($brandList as $brandItem){
            $brand_dropdown = $brand_dropdown. "<option value='".$brandItem->id."' >-- ".$brandItem->title." --</option>";
        }
        $val=0;
        $others="Others";
        $brand_dropdown = $brand_dropdown. "<option value='".$val."' >-- ".$others." --</option>";
        
        return $brand_dropdown;
    }
    
    
    /**
     * Update the user's profile information.
     */
    public function getcatalogue(StoreBrandProductCatalogueRequest $request)
    {
      $previous_url = $request->session()->pull('previous_url', 'default');

       
      $brandProductCatalogue = BrandProductCatalogue::where('product_id', '=', $request->product_id)
                                            ->where('brand_id', '=', $request->brand_id)
                                           ->first();
       
       
        if(!empty($brandProductCatalogue)){
            $filename = public_path()."/uploads/".$brandProductCatalogue->filename;
            
            $brand = BrandProductCatalogueRequest::create([
                'brand_id'       => $request->brand_id,
                'product_id'       => $request->product_id,
                'name'       => $request->name,
                'email' => $request->email,
                'status' => (isset($request->status))?1:0,
                'created_at' => time(),
                'updated_at' => time(),
            ]);
            
            
            //PDF file is stored under project/public/download/info.pdf
            
            $headers = array(
                'Content-Type: application/pdf',
            );
            
            return \Illuminate\Support\Facades\Response::download($filename, 'catalogue.pdf', $headers);
            
        //    return redirect()->back()->with('success_catalogue', 'Thank you for downloading');
        }else{
            return redirect()->back()->with('error_catalogue', 'Sorry, We dont have the particular catalogue.');
        }

            
       
        
        
        
        
    }
    
    
    /**
     * Display the user's profile form.
     */
    public function details($slug, Request $request): View
    {
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $productDetails = Product::where('status', '=', 1)
                                ->where('slug', '=', $slug)
        ->first();
        
        
        $ourBrandList = DB::table('brands')
        ->join('product_our_brands', 'brands.id', '=', 'product_our_brands.brand_id')
        ->select('brands.*')
        ->where("product_our_brands.product_id" , "=" , $productDetails->id)
        ->get();
        
        $partnerBrandList = DB::table('brands')
        ->join('product_partner_brands', 'brands.id', '=', 'product_partner_brands.brand_id')
        ->select('brands.*')
        ->where("product_partner_brands.product_id" , "=" , $productDetails->id)
        ->get();
        
        
        return view('website.product_details', [
            'productList' => $productList
            , 'productDetails' => $productDetails
            , 'ourBrandList' => $ourBrandList
            , 'partnerBrandList' => $partnerBrandList
            , 'brandList' => $brandList
        ]);
    }
}
