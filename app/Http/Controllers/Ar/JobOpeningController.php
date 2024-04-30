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
use App\Models\JobOpening;

class JobOpeningController extends Controller
{

    
    public function details($slug, Request $request): View
    {
         
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $jobOpeningDetails = JobOpening::where('status', '=', 1)
        ->where('slug', '=', $slug)
        ->first();
        
        return view('ar.website.jobopening.details', [
             'productList' => $productList
            , 'jobOpeningDetails' => $jobOpeningDetails
            , 'brandList' => $brandList
        ]);
    }
}
