<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\IpUtils;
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
    public function update(Request  $request)
    {
        $input = $request->only(['field1', 'field2', 'field3']);

        $response = Http::post('https://forms.zohopublic.com/zafcofzco/form/Test/formperma/tTmbVfQ4NzH1loyfafFw5xKFqrUW-FDMMZYXs_cSsnk/htmlRecords/submit',$request->all())->throw();
        // $recaptcha_response = $request->input('g-recaptcha-response');
       

        // if (is_null($recaptcha_response)) {
        //     return redirect()->back()->with('error', 'Please Complete the Recaptcha to proceed.');
        // }


        // $url = "https://www.google.com/recaptcha/api/siteverify";

        // $body = [
        //     'secret' =>'6LcSzWcpAAAAAKXuXLpdsoFx-Q-5VdjzxWm3Z3R5',
        //     'response' => $recaptcha_response,
        //     'remoteip' => IpUtils::anonymize($request->ip()) //anonymize the ip to be GDPR compliant. Otherwise just pass the default ip address
        // ];
     

        // $response = Http::asForm()->post($url, $body);

        // $result = json_decode($response);

        // if ($response->successful() && $result->success == true) {
            if ($response->successful()) {
    
        if($request->brand_id==NULL)
        {
            $bid=0;
        }
        else{
            $bid=$request->brand_id;
        }
        if($request->DecisionBox1)
        {
            $pid=5;
        }
        else{
            $pid=0;
        }
        if($request->DecisionBox)
        {
            $pid=6;
        }
        else{
            $pid=0;
        }
        if($request->DecisionBox2)
        {
            $pid=7;
        }
        else{
            $pid=0;
        }
        if($request->DecisionBox3)
        {
            $pid=0;
        }
        else{
            $pid=0;
        }

        if($request->type==NULL)
        {
            $typ=0;
        }
        else{
            $typ=$request->type;
        }
        if($request->SingleLine1 == Null)
        {
            $SingleLine1=0;
        }
        else{
            $SingleLine1=$request->SingleLine1 ;
        }
        
        $result = false;
        try {
            
            $content = [
                'subject' => 'Zacfo Website Enquiry',
                'body' => [
                    'country'       => $request->country,
                    'city'       => "nUll",
                    'brand_id'       => $bid,
                    'product_id'       => $pid,
                    'request_type'       => $SingleLine1,
                    'first_name'       => $request->first_name,
                    //'middle_name'       => $request->middle_name,
                    'last_name'       => $request->last_name,
                    'email'       => $request->email,
                    'telephone_code' => " ",
                    'phone_number'       => $request->phone_number,
                    'message' => $request->MultiLine5,
                ]
            ];
            
            \Illuminate\Support\Facades\Mail::to('kmmanuel2000@gmail.com')->send(new SampleMail($content));#marketing@zafco.com
            
            $result = ContactUs::create([
                'country'       => $request->SingleLine,
                'city'       => $request->city,
                'brand_id'       => $bid,
                'product_id'       => $pid,
                'request_type'       => $SingleLine1,
                'first_name'       => $request->Name_First,
                //'middle_name'       => $request->middle_name,
                'last_name'       => $request->Name_Last,
                'email'       => $request->Email,
                'telephone_code' => $request->telephone_code,
                'phone_number'       => $request->PhoneNumber_countrycode,
                'c_type'=>$request->Radio,
            
                'message' => $request->MultiLine5,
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
      
            return redirect()->back()->with('success', 'Thank you for contacting. Our executive will call you soon');
        }else{
            return redirect()->back()->with('error', 'please try again');
        }
    }


    public function contact(Request $request)
    {
 
        $recaptcha_response = $request->input('g-recaptcha-response');
        if (is_null($recaptcha_response)) {
            return redirect()->back()->with('error', 'Please Complete the Recaptcha to proceed');
        }


        $url = "https://www.google.com/recaptcha/api/siteverify";

        $body = [
            'secret' =>'6LcSzWcpAAAAAKXuXLpdsoFx-Q-5VdjzxWm3Z3R5',
            'response' => $recaptcha_response,
            'remoteip' => IpUtils::anonymize($request->ip()) //anonymize the ip to be GDPR compliant. Otherwise just pass the default ip address
        ];
     

        $response = Http::asForm()->post($url, $body);

        $result = json_decode($response);

        if ($response->successful() && $result->success == true) {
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
        
        \Illuminate\Support\Facades\Mail::to('marketing@zafco.com')->send(new SampleMail($content));
        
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

    return redirect()->back()->with('success', 'Thank you for contacting us.Our team will contact you shortly');
}
  else{
        return redirect()->back()->with('error', 'Please Complete the Recaptcha Again to proceed');
    }
    
    
    

}

public function homepage(Request $request){
    return redirect()->back()->with('success', 'Thank you for contacting us.Our team will contact you shortly');
}
}