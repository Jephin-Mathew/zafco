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
        
        $brandCatalogue = BrandCatalogue::where('status', '=', 1)
            ->where("brand_id", '=', $brandDetails->id)
            ->first();
        
// // Determine the category based on brand details
// $category = '';

// if ($brandDetails->slug === 'zeetex') {
//     // Determine category based on your application logic
//     // For example, you can check if the brand name contains certain keywords
//     // Assuming here that the category is determined based on the brand name
//     if (stripos($brandDetails->name, 'tyres') !== true) {
//         $category = 'tyres';
//     } elseif (stripos($brandDetails->name, 'batteries') !== true) {
//         $category = 'batteries';
//     } elseif (stripos($brandDetails->name, 'lubricants') !== true) {
//         $category = 'lubricants';
//     }
// }


        return view('website.brand_details', [
            'productList' => $productList,
            'brandDetails' => $brandDetails,
            'faqList' => $faqList,
            'brandCatalogue' => $brandCatalogue,
            'brandList' => $brandList,
            // 'category' => $category,
        ]);
    }
}