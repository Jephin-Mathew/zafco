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
use App\Models\BrandProductCatalogueRequest;
use App\Http\Requests\StoreBrandProductCatalogueRequest;
use App\Models\BrandProductCatalogue;
use Illuminate\Http\Response;
use App\Models\ContactUs;
use App\Http\Requests\StoreContactUsRequest;
use App\Http\Requests\StoreSubscriberRequest;
use App\Models\Subscriber;

class SubscribeController extends Controller
{
    
    /**
     * Update the user's profile information.
     */
    public function update(StoreSubscriberRequest $request)
    {
        
      
        $brand = Subscriber::create([
            'email'       => $request->email,
            'status' => 1,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        
        if($brand){
            return redirect()->back()->with('success_email_subscribe', 'You are successfully added to our email list');
        }else{
            return redirect()->back()->with('error_email_subscribe', 'Something went wrong. Please try again');
        }
    }
    
    
    
}
