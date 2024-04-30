<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers; 

class AdminController extends Controller
{
    
  
    /**
     * Show the profile for a given user.
     */
    public function login(): View
    {
        
        return view('admin.login');
    }
    
    
    /**
     * Show the profile for a given user.
     */
    public function validatelogin(Request $request): RedirectResponse
    {
        
        
        $validatedData = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email field is required.',
            'password.required' => 'Password field is required.',
            'email.email' => 'Email field must be email address.'
        ]);
        
        $password = bcrypt($request->input('password'));
        $email = $request->input('email');
        $password = $request->input('password');
        
        
        if (Auth::attempt(['email' => $email, 'password' => $password])) {
            // Success
            return redirect()->intended('/user/dashboard');
        } else {
            // Go back on error (or do what you want)
                return back()->with('errors', ['The email or password is incorrect.']);
            
        }
        
    }
    
    
    /**
     * Show the profile for a given user.
     */
    public function create(): View
    {
        
        return view('admin.create');
    }
    
    
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): RedirectResponse
    {
        
        $validatedData = $request->validate([
            'name' => 'required',
            'password' => 'required|min:5',
            'email' => 'required|email|unique:users'
        ], [
            'name.required' => 'Name field is required.',
            'password.required' => 'Password field is required.',
            'email.required' => 'Email field is required.',
            'email.email' => 'Email field must be email address.'
        ]);
        
        $validatedData['password'] = bcrypt($validatedData['password']);
        $user = User::create($validatedData);
        
        return back()->with('success', 'User created successfully.');
    }
    
    
    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        
        $request->session()->invalidate();
        
        $request->session()->regenerateToken();
        
        return redirect('/admin/login');
    }
    
}
