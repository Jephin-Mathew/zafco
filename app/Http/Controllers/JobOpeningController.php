<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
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
use App\Models\JobModel;
use Illuminate\Support\Facades\DB;
use App\Models\JobOpening;
use Illuminate\Support\Facades\Storage;
use App\Mail\SampleMail2;
use App\Mail\SampleMail;
use Illuminate\Support\Facades\Mail;

class JobOpeningController extends Controller
{

    
    public function details($slug, Request $request): View
    {
         
        $productList = Product::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        
        $brandList = Brand::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        $jobOpeningDetails = JobOpening::where('status', '=', 1)
        ->where('slug', '=', $slug)
        ->first();

        $jobOpenings = JobOpening::where('status', '=', 1)
        ->orderBy('priority')
        ->get();
        
        return view('website.jobopening.details', [
             'productList' => $productList
            , 'jobOpeningDetails' => $jobOpeningDetails
            , 'brandList' => $brandList,
            'jobOpenings' =>$jobOpenings 
        ]);
    }


    public function getdata(Request $req)
    {
        $req->validate([
            'phno' => [
                'required',
                'numeric',
    
            ],
        ]);
        $phno=$req->telephone_code+$req->phno;
        $resume=$req->resume;
        $or=$resume->getClientOriginalName();


        
        $ext      = $resume->extension();
        $contents = file_get_contents($resume);
        // $filename = str::random(25);
        $path     = "jobopening/$or";
        Storage::disk('public')->put($path, $contents);
        

        $job=new JobModel();
        $job->fname=request('fname');
        $job->lname=request('lname');
        $job->email=request('email');
        $job->phno=$phno;
        $job->job_title=request('job_title');
        $job->resume=$resume->getClientOriginalName();
        $job->save();

        // try {
            
            // $content = [
            //     'subject' => 'Zacfo Job Application',
            //     'body' => [
            //         'Job_Title'       => $req->job_title,
            //         'First_Name'       => $req->fname,
            //         'Last_Name'       => $req->lname,
            //         'Email'       => $req->email,
            //         'Phone_Number'       => $req->phno,
                    
            //     ]
            // ];
            
            // \Illuminate\Support\Facades\Mail::to('kmmanuel2000@gmail.com')->send(new SampleMail2($content));

           
            try{

            $content = [
                'subject' => 'Zacfo Job Application',
                'body' => [
                    'country'       => '',
                    'city'       => '',
                    'brand_id'       => '',
                    'product_id'       => '',
                    'request_type'       => '',
                    'first_name'       => $req->fname,
                    //'middle_name'       => $request->middle_name,
                    'last_name'       => $req->lname,
                    'email'       => $req->email,
                    'telephone_code' => $req->telephone_code,
                    'phone_number'       => $phno,
                    'message' => '',
                ]
            ];
            
            $mail = new SampleMail($content);

         

            // Attach the PDF file to the email
            $pdfPath = public_path('uploads/jobopening/'.$or);
            $mail->attach($pdfPath, [
                'as' => 'Resume.pdf', // Optionally, you can specify a custom filename
                'mime' => 'application/pdf',
            ]);
        
            // Send the email
            \Illuminate\Support\Facades\Mail::to('careers@zafco.com')->send($mail);
        }catch(Exception $e) {
            echo "<pre>";
            print_r($e->getMessage());
            die();
            
        }





        return back()->with('success', 'Thank you for showing interest');
         
    
        
    }
}
