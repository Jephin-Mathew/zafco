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
use App\Models\Testimonial;

class HomeController extends Controller
{
    
    public function changeLanguage(Request $request, string $language)
    {
        $request->session()->put('site_lang', $language);
        $value = $request->session()->get('site_lang');
    
        if($value == "ar"){
            return Redirect::route('/ar');
        } elseif ($value == "rs") {
            return Redirect::route('/rs');
        } else {
            return Redirect::route('/');
        }
    }
    
    /**
     * Display the user's profile form.
     */
    public function index(Request $request): View
    {
        $request->session()->put('site_lang', "en");
        
        $bannerList = HomeBanner::where('status', '=', 1)
                                            ->orderBy('priority')
                                            ->get();
        
        $productHeadingContent = Textblock::find(1);                                    
        $brandHeadingContent = Textblock::find(2);
        $blogHeadingContent = Textblock::find(3);
        $contactHeadingContent = Textblock::find(4);
        $catalogHeadingContent = Textblock::find(5);
        
        
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $blogList = Blog::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $testimonial = Testimonial::where('status', '=', 1)->get();

        return view('website.index', [
            'bannerList' => $bannerList,
            'brandHeadingContent' => $brandHeadingContent,
            'productList' => $productList,
            'brandList' => $brandList,
            'productHeadingContent' => $productHeadingContent,
            'blogList' => $blogList,
            'blogHeadingContent' => $blogHeadingContent,
            'contactHeadingContent' => $contactHeadingContent,
            'catalogHeadingContent' => $catalogHeadingContent,
            'testimonial' => $testimonial,
        ]);
    }
}
