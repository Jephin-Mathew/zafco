<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBrandRequest;
use App\Http\Requests\Admin\UpdateBrandRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\ContactUs;
use Illuminate\Support\Facades\DB;
use App\Models\Product;


class ContactUsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list  = ContactUs::where('status', '!=', 2)->get();

         foreach($list as $listitem){
    
            /* $product[] =  DB::table('product') ->where('product_id','=', $listitem->product_id); */

            $product[] =  Product::where('id','=', $listitem->product_id)->pluck('title');
        } 
        // dd($product);
        return view('admin.contact-us.index', ['list' => $list,'product'=> $product]);
    
    }
    
     
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $homeBanner = ContactUs::find($id);
        
        $homeBanner->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.contact-us')
        ->with('success','Deleted successfully');
        
    }
    public function view($id)
    {
        $homeBanner = ContactUs::find($id);

        // dd($homeBanner->message);
        
   
        
        return view('admin.contact-us.view', ['message' => $homeBanner->message]);
        
    }
    
}