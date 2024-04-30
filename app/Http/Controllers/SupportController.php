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
use App\Models\Country;
use App\Models\BrandProductWarrantyCard;
use App\Http\Requests\StoreBrandProductWarrantyCardRequest;
use App\Models\BrandProductWarrantyCardRequest;

class SupportController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function catalogue(Request $request): View
    {
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $content = Textblock::find(11);
        return view('website.support.catalogue', [
            'productList' => $productList,
            'brandList' => $brandList,
            'content' => $content,
            'brandList' => $brandList
            
        ]);
        
    }
    
    public function technicalinfo(Request $request): View
    {
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $content = Textblock::find(12);
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        return view('website.support.technicalinfo', [
            'productList' => $productList,
            'content' => $content,
            'brandList' => $brandList
        ]);
        
    }
    
    public function warrantycenter(Request $request): View
    {
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $content = Textblock::find(13);
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $countryList = Country::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        return view('website.support.warrantycenter', [
            'productList' => $productList,
            'content' => $content,
            'brandList' => $brandList,
            'countryList' => $countryList
        ]);
        
    }
    
    
    public function getwarrantycard(StoreBrandProductWarrantyCardRequest $request)
    {
        $previous_url = $request->session()->pull('previous_url', 'default');
        
        
        $brandProductWarrantyCard = BrandProductWarrantyCard::where('product_id', '=', $request->product_id)
        ->where('brand_id', '=', $request->brand_id)
        ->where('country_id', '=', $request->country_id)
        ->first();
        
        
        $filename = public_path()."/uploads/".$brandProductWarrantyCard->filename;
        
        $brand = BrandProductWarrantyCardRequest::create([
            'country_id'       => $request->country_id,
            'brand_id'       => $request->brand_id,
            'product_id'       => $request->product_id,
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
        
        
        return redirect(route('/'));
    }
    
    public function bbenquiry(Request $request): View
    {
        
        $content = Textblock::find(15);
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        return view('website.support.bbenquiry', [
            'productList' => $productList,
            'content' => $content,
            'brandList' => $brandList
        ]);
        
    }
    
    public function bcenquiry(Request $request): View
    {
        
        $content = Textblock::find(16);
        
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        return view('website.support.bcenquiry', [
            'productList' => $productList,
            'content' => $content,
            'brandList' => $brandList
        ]);
        
    }

    public function bcenquiry2(Request $request)
    {
        
        $content = Textblock::find(16);
        
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        return view('website.support.enquirytest', [
            'productList' => $productList,
            'content' => $content,
            'brandList' => $brandList
        ]);
        
    }
    public function result(Request $request)
    {
        
        $content = Textblock::find(16);
        
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        return view('website.support.bcenquiry', [
            'productList' => $productList,
            'content' => $content,
            'brandList' => $brandList,
            'success' => 'Thank you for contacting us.Our team will contact you shortly',
        ])->with('success', 'Thank you for contacting us.Our team will contact you shortly');
        
    }
    
}
