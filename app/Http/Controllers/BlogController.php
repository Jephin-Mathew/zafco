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

class BlogController extends Controller
{

    
    public function index(Request $request): View
    {
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $blogList = Blog::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $content = Textblock::find(14);
        
        $subcontent = Textblock::find(20);
        
        return view('website.blog.index', [
            'blogList' => $blogList
            , 'productList' => $productList
            , 'content' => $content
            , 'subcontent' => $subcontent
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
        
        
        $blogDetails = Blog::where('status', '=', 1)
        ->where('slug', '=', $slug)
        ->first();
        
        $relatedBlogList = Blog::where('status', '=', 1)
            ->where("id", "!=", $blogDetails->id)
        ->orderBy('priority')
        ->get();
        
        return view('website.blog.details', [
             'productList' => $productList
            , 'blogDetails' => $blogDetails
            , 'relatedBlogList' => $relatedBlogList
            , 'brandList' => $brandList
        ]);
    }
    public function privacy()
    {
        $data = DB::table('privacy')->first();
        return view('website.privacy',['data'=>$data]);
    }
    public function privacyar()
    {
        $data = DB::table('privacy')->first();
        return view('ar.website.privacy',['data'=>$data]);
    }
}
