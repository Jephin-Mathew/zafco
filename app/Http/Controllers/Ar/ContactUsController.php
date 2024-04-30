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
use App\Mail\SampleMail;
class ContactUsController extends Controller
{
    
    /**
     * Update the user's profile information.
     */
    public function update(StoreContactUsRequest $request)
    {
      
        if($request->brand_id==NULL)
        {
            $bid=0;
        }
        else{
            $bid=$request->brand_id;
        }
        if($request->product_id==NULL)
        {
            $pid=0;
        }
        else{
            $pid=$request->product_id;
        }

        if($request->type==NULL)
        {
            $typ=0;
        }
        else{
            $typ=$request->type;
        }
        
        $result = false;
        try {
            
            $content = [
                'subject' => 'Zacfo Website Enquiry',
                'body' => [
                    'country'       => $request->country,
                    'city'       => $request->city,
                    'brand_id'       => $bid,
                    'product_id'       => $pid,
                    'request_type'       => $request->request_type,
                    'first_name'       => $request->first_name,
                    //'middle_name'       => $request->middle_name,
                    'last_name'       => $request->last_name,
                    'email'       => $request->email,
                    'telephone_code' => $request->telephone_code,
                    'phone_number'       => $request->phone_number,
                    'message' => $request->message,
                ]
            ];
            
            \Illuminate\Support\Facades\Mail::to('sreekumarbprabhu@gmail.com')->send(new SampleMail($content));
            
            $result = ContactUs::create([
                'country'       => $request->country,
                'city'       => $request->city,
                'brand_id'       => $bid,
                'product_id'       => $pid,
                'request_type'       => $request->request_type,
                'first_name'       => $request->first_name,
                //'middle_name'       => $request->middle_name,
                'last_name'       => $request->last_name,
                'email'       => $request->email,
                'telephone_code' => $request->telephone_code,
                'phone_number'       => $request->phone_number,
                'message' => $request->message,
                'status' => 1,
                'created_at' => time(),
                'updated_at' => time(),
                'tyre_type'=>$typ,
            ]);
            
            
            
            
        } catch (Exception $e) {
            echo "<pre>";
            print_r($e->getMessage());
            die();
            
        }
      
        
        if($result){
            return redirect()->back()->with('success', 'Thank you for contacting. Our executive will call you soon');
        }else{
            return redirect()->back()->with('error', 'Something went wrong. Please try again');
        }
    }


    public function contact(Request $request)
    {
 
    
     
    $result = false;
    try {
        
        $content = [
            'subject' => 'Zacfo Website Enquiry',
            'body' => [
                'country'       => ' ',
                'city'       => ' ',
                'brand_id'       =>  ' ',
                'product_id'       =>  ' ',
                'request_type'       =>  ' ',
                'first_name'       => $request->first_name,
                //'middle_name'       => $request->middle_name,
                'last_name'       => $request->last_name,
                'email'       => $request->email,
                'telephone_code' => $request->telephone_code,
                'phone_number'       => $request->phone_number,
                'message' => $request->message,
            ]
        ];
        
        \Illuminate\Support\Facades\Mail::to('sreekumarbprabhu@gmail.com')->send(new SampleMail($content));
        
        $result = ContactUs::create([
            'country'       => 0,
            'city'       => NULL,
            'brand_id'       => 0,
            'product_id'       => 0,
            'request_type'       => NULL,
            'first_name'       => $request->name,
            //'middle_name'       => $request->middle_name,
            'last_name'       => NULL,
            'email'       => $request->email,
            'telephone_code' => NULL,
            'phone_number'       => $request->phone_number,
            'message' => $request->message,
            'status' => 1,
            'created_at' => time(),
            'updated_at' => time(),
            'tyre_type'=>0,
        ]);
        
        
        
        
    } catch (Exception $e) {
        echo "<pre>";
        print_r($e->getMessage());
        die();
        
    }
  
    
    if($result){
        return redirect()->back()->with('success', 'Thank you for contacting.');
    }else{
        return redirect()->back()->with('error', 'Something went wrong. Please try again');
    }
    
    
    
}
    
}
