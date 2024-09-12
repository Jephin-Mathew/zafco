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
use App\Models\Event;
use App\Models\Eventimg;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{

    
    public function index(Request $request): View
    {
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $blogList = Event::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $content =Event::where('status', '=', 1)
        ->where('featured',1)
        ->first();
        
        $subcontent = Textblock::find(21);
        
        // return view('website.blog.index', [
        //     'blogList' => $blogList
        //     , 'productList' => $productList
        //     , 'content' => $content
        //     , 'subcontent' => $subcontent
        //     , 'brandList' => $brandList
        // ]);
        return view('website.event.index', [
            'blogList' => $blogList,
                'productList' => $productList
                , 'brandList' => $brandList
                , 'content' => $content,
                 'subcontent' => $subcontent
            ]);
    }
    
    public function indexar(Request $request): View
    {
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $blogList = Event::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $content =Event::where('status', '=', 1)
        ->where('featured',1)
        ->first();
        
        $subcontent = Textblock::find(21);
        
        // return view('website.blog.index', [
        //     'blogList' => $blogList
        //     , 'productList' => $productList
        //     , 'content' => $content
        //     , 'subcontent' => $subcontent
        //     , 'brandList' => $brandList
        // ]);
        return view('website.eventar.index', [
            'blogList' => $blogList,
                'productList' => $productList
                , 'brandList' => $brandList
                , 'content' => $content,
                 'subcontent' => $subcontent
            ]);
    }
    public function indexrs(Request $request): View
    {
        
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $blogList = Event::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $content =Event::where('status', '=', 1)
        ->where('featured',1)
        ->first();
        
        $subcontent = Textblock::find(21);
        
        // return view('website.blog.index', [
        //     'blogList' => $blogList
        //     , 'productList' => $productList
        //     , 'content' => $content
        //     , 'subcontent' => $subcontent
        //     , 'brandList' => $brandList
        // ]);
        return view('website.eventrs.index', [
            'blogList' => $blogList,
                'productList' => $productList
                , 'brandList' => $brandList
                , 'content' => $content,
                 'subcontent' => $subcontent
            ]);
    }


    public function details($slug,$id,Request $request): View
    {
         
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $blogDetails = Event::where('status', '=', 1)
        ->where('slug', '=', $slug)
        ->first();

        $list = Eventimg::where('status', '=', 0)
        ->where('event', '=', $id)->get();;

        
        
        $relatedBlogList = Event::where('status', '=', 1)
            ->where("id", "!=", $blogDetails->id)
        ->orderBy('priority')
        ->get();
        
        return view('website.event.details', [
             'productList' => $productList
            , 'blogDetails' => $blogDetails
            , 'relatedBlogList' => $relatedBlogList
            , 'brandList' => $brandList
            , 'list' => $list
        ]);
    }


    public function detailsar($slug,$id,Request $request): View
    {
         
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $blogDetails = Event::where('status', '=', 1)
        ->where('slug', '=', $slug)
        ->first();

        $list = Eventimg::where('status', '=', 0)
        ->where('event', '=', $id)->get();;

        
        
        $relatedBlogList = Event::where('status', '=', 1)
            ->where("id", "!=", $blogDetails->id)
        ->orderBy('priority')
        ->get();
        
        return view('website.eventar.details', [
             'productList' => $productList
            , 'blogDetails' => $blogDetails
            , 'relatedBlogList' => $relatedBlogList
            , 'brandList' => $brandList
            , 'list' => $list
        ]);
    }

    
    public function detailsrs($slug,$id,Request $request): View
    {
         
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $blogDetails = Event::where('status', '=', 1)
        ->where('slug', '=', $slug)
        ->first();

        $list = Eventimg::where('status', '=', 0)
        ->where('event', '=', $id)->get();;

        
        
        $relatedBlogList = Event::where('status', '=', 1)
            ->where("id", "!=", $blogDetails->id)
        ->orderBy('priority')
        ->get();
        
        return view('website.eventrs.details', [
             'productList' => $productList
            , 'blogDetails' => $blogDetails
            , 'relatedBlogList' => $relatedBlogList
            , 'brandList' => $brandList
            , 'list' => $list
        ]);
    }
   
}
