<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogRequest;
use App\Http\Requests\Admin\UpdateBlogRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;


class CkeditorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function upload()
    {
        if(isset($_FILES['upload']['name']))
        {
            $file = $_FILES['upload']['tmp_name'];
            $file_name = $_FILES['upload']['name'];
            $file_name_array = explode(".", $file_name);
            $extension = end($file_name_array);
            $new_image_name = rand() . '.' . $extension;
            
           $path = 'ckeditor/' . $new_image_name;
           
           $contents = file_get_contents($file);

           Storage::disk('public')->put($path, $contents);
           
                $function_number = $_GET['CKEditorFuncNum'];
                $url =  config('app.url')."/uploads/".$path;
                $message = '';
                echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($function_number, '$url', '$message');</script>";
            
        }
        
    }
    
    
}