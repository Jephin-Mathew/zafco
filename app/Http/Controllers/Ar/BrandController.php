<?php

namespace App\Http\Controllers\Ar;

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
use App\Models\BrandFaq;
use App\Models\BrandCatalogue;

class BrandController extends Controller
{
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
        
        
        $brandDetails = Brand::where('status', '=', 1)
                                ->where('slug', '=', $slug)
        ->first();
        
        
        $faqList = BrandFaq::where('status', '=', 1)
                            ->where("brand_id", '=', $brandDetails->id)
        ->orderBy('priority')
        ->get();
        
        $catalogueList = BrandCatalogue::where('status', '=', 1)
        ->where("brand_id", '=', $brandDetails->id)
        ->orderBy('priority')
        ->get();
        
        
        return view('ar.website.brand_details', [
            'productList' => $productList
            , 'brandDetails' => $brandDetails
            , 'faqList' => $faqList
            , 'catalogueList' => $catalogueList
            , 'brandList' => $brandList
        ]);
    }
}
