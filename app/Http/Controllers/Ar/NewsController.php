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
use App\Models\News;

class NewsController extends Controller
{

    
    public function index(Request $request): View
    {
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $newsList = News::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $content = Textblock::find(19);
        
        return view('ar.website.news.index', [
            'newsList' => $newsList
            , 'productList' => $productList
            , 'content' => $content
            , 'brandList' => $brandList
        ]);
    }
    
    public function details($slug, Request $request): View
    {
         
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $newsDetails = News::where('status', '=', 1)
        ->where('slug', '=', $slug)
        ->first();
        
        $relatedNewsList = News::where('status', '=', 1)
        ->where("id", "!=", $newsDetails->id)
        ->orderBy('priority')
        ->get();
        
        return view('ar.website.news.details', [
             'productList' => $productList
            , 'newsDetails' => $newsDetails
            , 'relatedNewsList' => $relatedNewsList
            , 'brandList' => $brandList
        ]);
    }
}
