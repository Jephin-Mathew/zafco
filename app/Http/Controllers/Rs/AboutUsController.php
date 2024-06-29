<?php

namespace App\Http\Controllers\Rs;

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
use App\Models\Aboutus;
use App\Models\Milestone;
use App\Models\Mission;
use App\Models\Value;
use App\Models\JobOpening;

class AboutUsController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function details(Request $request): View
    {
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $aboutUsDetails = Aboutus::first();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $milestoneList = Milestone::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        return view('rs.website.aboutus.details', [
            'productList' => $productList
            , 'aboutUsDetails' => $aboutUsDetails
            , 'brandList' => $brandList
            , 'milestoneList' => $milestoneList
            , 'brandList' => $brandList
        ]);
    }
    
    public function mission(Request $request): View
    {
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $missionDetails = Mission::first();
        
        $valueList = Value::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        return view('rs.website.aboutus.mission', [
            'productList' => $productList
            , 'missionDetails' => $missionDetails
            , 'valueList' => $valueList
            , 'brandList' => $brandList
        ]);
    }
    
    
    public function life(Request $request): View
    {
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $titleContent = Textblock::find(7);
        $highlightWorkFreedomContent = Textblock::find(8);
        $highlightPaidHighlightContent = Textblock::find(9);
        $highlightChallenginContent = Textblock::find(10);
        
        $jobOpenings = JobOpening::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        return view('rs.website.aboutus.life', [
            'productList' => $productList
            , 'titleContent' => $titleContent
            , 'highlightWorkFreedomContent' => $highlightWorkFreedomContent
            , 'highlightPaidHighlightContent' => $highlightPaidHighlightContent
            , 'highlightChallenginContent' => $highlightChallenginContent
            , 'jobOpenings' => $jobOpenings
            , 'brandList' => $brandList
        ]);
    }
}
