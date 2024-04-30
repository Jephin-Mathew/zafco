<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Contracts\View\View;


class UserController extends Controller
{
    /**
     * Show the profile for a given user.
     */
    public function profile(): View
    {
        
        return view('user.profile');
    }

    
    /**
     * Show the profile for a given user.
     */
    public function dashboard(): View
    {
        
        
        return view('user.dashboard', [
        ]);
    }
    
}
