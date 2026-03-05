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
use App\Models\ProductSubProduct;
use Illuminate\Support\Facades\DB;
use App\Models\BrandProductCatalogueRequest;
use App\Http\Requests\StoreBrandProductCatalogueRequest;
use App\Models\BrandProductCatalogue;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    
    
    // public function getBrandByProductId(Request $request){
        
    //     $product_id = $request->product_id;
        
        
        
    //     $brandList = Brand::select("brands.*")
    //     ->join("brand_product_catalogue","brands.id","=","brand_product_catalogue.brand_id")
    //     ->where("brand_product_catalogue.product_id", "=", $product_id)
    //     ->get();
        
    //     $brand_dropdown = "<option selected='' disabled=''>-- Select Brands --</option>";
        
    //     foreach($brandList as $brandItem){
    //         $brand_dropdown = $brand_dropdown. "<option value='".$brandItem->id."' >-- ".$brandItem->title." --</option>";
    //     }
    //     $val=0;
    //     $others="Others";
    //     $brand_dropdown = $brand_dropdown. "<option value='".$val."' >-- ".$others." --</option>";
        
    //     return $brand_dropdown;
    // }
    public function getBrandByProductId(Request $request)
{
    $product_id = $request->product_id;
    $is_sub_product = false;
    $sub_product_id = null;
    
    // Check if this is a sub-product selection
    if (strpos($product_id, 'sub_') === 0) {
        $is_sub_product = true;
        // Extract sub-product ID and field number
        list($prefix, $sub_id, $field_num) = explode('_', $product_id);
        $sub_product_id = $sub_id;
        
        // Get the parent product ID for this sub-product
        $subProduct = ProductSubProduct::find($sub_id);
        if ($subProduct) {
            $product_id = $subProduct->product_id;
        }
    }
    
    // Query to get brands based on product_id and optionally sub_product_id
    $query = Brand::select("brands.*")
        ->join("brand_product_catalogue", "brands.id", "=", "brand_product_catalogue.brand_id")
        ->where("brand_product_catalogue.product_id", "=", $product_id);
    
    // Add sub-product filter if applicable
    if ($is_sub_product && $sub_product_id) {
        $query->where("brand_product_catalogue.sub_product_id", "=", $sub_product_id);
    } elseif (!$is_sub_product) {
        // If it's a main product, only get brands without sub-products
        $query->whereNull("brand_product_catalogue.sub_product_id");
    }
    
    $brandList = $query->get();
    
    $brand_dropdown = "<option selected='' disabled=''>-- Select Brands --</option>";
    
    foreach($brandList as $brandItem){
        $brand_dropdown = $brand_dropdown . "<option value='" . $brandItem->id . "'>" . $brandItem->title . "</option>";
    }
    
    $val = 0;
    $others = "Others";
    $brand_dropdown = $brand_dropdown . "<option value='" . $val . "'>" . $others . "</option>";
    
    return $brand_dropdown;
}

    
    /**
     * Update the user's profile information.
     */
    // public function getcatalogue(StoreBrandProductCatalogueRequest $request)
    // {
    //   $previous_url = $request->session()->pull('previous_url', 'default');

       
    //   $brandProductCatalogue = BrandProductCatalogue::where('product_id', '=', $request->product_id)
    //                                         ->where('brand_id', '=', $request->brand_id)
    //                                        ->first();
       
       
    //     if(!empty($brandProductCatalogue)){
    //         $filename = public_path()."/uploads/".$brandProductCatalogue->filename;
            
    //         $brand = BrandProductCatalogueRequest::create([
    //             'brand_id'       => $request->brand_id,
    //             'product_id'       => $request->product_id,
    //             'name'       => $request->name,
    //             'email' => $request->email,
    //             'status' => (isset($request->status))?1:0,
    //             'created_at' => time(),
    //             'updated_at' => time(),
    //         ]);
            
            
    //         //PDF file is stored under project/public/download/info.pdf
            
    //         $headers = array(
    //             'Content-Type: application/pdf',
    //         );
            
    //         return \Illuminate\Support\Facades\Response::download($filename, 'catalogue.pdf', $headers);
            
    //     //    return redirect()->back()->with('success_catalogue', 'Thank you for downloading');
    //     }else{
    //         return redirect()->back()->with('error_catalogue', 'Sorry, We dont have the particular catalogue.');
    //     }
    // }

    public function getcatalogue(StoreBrandProductCatalogueRequest $request)
    {
        $product_id = $request->product_id;
        $sub_product_id = null;
    
        // ✅ Check if this is a sub-product selection
        if (strpos($product_id, 'sub_') === 0) {
            list($prefix, $sub_id, $field_num) = explode('_', $product_id);
            $sub_product_id = (int) $sub_id; // ✅ Correct sub-product ID as integer
    
            // ✅ Get the parent product ID from sub-product
            $subProduct = ProductSubProduct::find($sub_product_id);
            if ($subProduct) {
                $product_id = $subProduct->product_id; // ✅ Assign correct parent product ID
            } else {
                return redirect()->back()->with('error_catalogue', 'Invalid sub-product selected.');
            }
        }
    
        // ✅ Query to find the catalog
        $query = BrandProductCatalogue::where('product_id', '=', $product_id)
            ->where('brand_id', '=', $request->brand_id);
    
        // ✅ If sub-product is selected, filter by sub_product_id
        if ($sub_product_id) {
            $query->where('sub_product_id', '=', $sub_product_id);
        } else {
            $query->whereNull('sub_product_id');
        }
    
        $brandProductCatalogue = $query->first();
    
        // ✅ Check if catalogue is available
        if (!empty($brandProductCatalogue)) {
            $filename = public_path() . "/uploads/" . $brandProductCatalogue->filename;
    
            // ✅ Create download record with correct product and sub-product IDs
            BrandProductCatalogueRequest::create([
                'brand_id' => $request->brand_id,
                'product_id' => $product_id, // ✅ Correct product ID
                'sub_product_id' => $sub_product_id, // ✅ Save sub-product ID if available
                'name' => $request->name,
                'email' => $request->email,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    
            // ✅ Return the file as a download response
            return response()->download($filename, 'catalogue.pdf', [
                'Content-Type' => 'application/pdf',
            ]);
        } else {
            // ✅ Catalogue not available
            return redirect()->back()->with('error_catalogue', 'Sorry, the catalogue for this selection is not available.');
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
