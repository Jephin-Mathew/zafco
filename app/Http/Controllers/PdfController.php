<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{
    public function view()
    {
        $filePath = public_path('uploads/pdf/zoh_final.pdf'); 

        if (!file_exists($filePath)) {
            abort(404, 'PDF file not found.');
        }

        $headers = [
            'Content-Type' => 'application/pdf',
        ];

        return Response::make(file_get_contents($filePath), 200, $headers);
    }



    public function viewArmstrong()
    {
        $filePath = public_path('uploads/pdf/armstrong.pdf');

        if (!file_exists($filePath)) {
            abort(404, 'PDF file not found.');
        }

        $headers = [
            'Content-Type' => 'application/pdf',
        ];

        return Response::make(file_get_contents($filePath), 200, $headers);
    }
}
