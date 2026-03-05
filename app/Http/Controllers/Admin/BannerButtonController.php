<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BannerButton;
use App\Models\HomeBanner;
use App\Http\Requests\Admin\StoreBannerButtonRequest;
use App\Http\Requests\Admin\UpdateBannerButtonRequest;

class BannerButtonController extends Controller
{
    public function index()
    {
        $buttons = BannerButton::where('status', '!=', 2)->get();
        return view('admin.banner_button.index', ['buttons' => $buttons]);
    }

    public function create()
    {
        $banners = HomeBanner::where('status', '!=', 2)->get();
        return view('admin.banner_button.create', compact('banners'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'banner_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'link' => 'required|url',
            'title_2' => 'nullable|string|max:255',
            'link_2' => 'nullable|url',
            'title_ar' => 'nullable|string|max:255',
            'link_ar' => 'nullable|url',
            'title_ar2' => 'nullable|string|max:255',
            'link_ar2' => 'nullable|url',
            'title_rs' => 'nullable|string|max:255',
            'link_rs' => 'nullable|url',
            'title_rs2' => 'nullable|string|max:255',
            'link_rs2' => 'nullable|url',
            'status' => 'nullable|boolean'
        ]);

        // Convert checkbox value to 1 or 0
        $validatedData['status'] = $request->has('status') ? 1 : 0;

        // Save to database
        BannerButton::create($validatedData);

        return redirect()->route('admin.banner_button.index')->with('success', 'Button created successfully.');
    }

    public function edit($id)
    {
        $bannerButton = BannerButton::findOrFail($id);
        $banners = HomeBanner::where('status', '!=', 2)->get(); // Ensure this is filtered correctly
        return view('admin.banner_button.edit', compact('bannerButton', 'banners')); // Pass 'banners' to the view
    }
    
    public function update(Request $request, $id)
    {
        $bannerButton = BannerButton::findOrFail($id);

        $validatedData = $request->validate([
            'title' => 'required|string|max:250',
            'link' => 'required|url|max:250',
            'title_2' => 'nullable|string|max:255',
            'link_2' => 'nullable|url',
            'title_ar' => 'nullable|string|max:255',
            'link_ar' => 'nullable|url',
            'title_ar2' => 'nullable|string|max:255',
            'link_ar2' => 'nullable|url',
            'title_rs' => 'nullable|string|max:255',
            'link_rs' => 'nullable|url',
            'title_rs2' => 'nullable|string|max:255',
            'link_rs2' => 'nullable|url',
            'status' => 'nullable|boolean'
        ]);

        $validatedData['status'] = $request->has('status') ? 1 : 0;

        $bannerButton->update($validatedData);

        return redirect()->route('admin.banner_button.index')->with('success', 'Button updated successfully.');
    }

    public function destroy($id)
    {
        $bannerButton = BannerButton::findOrFail($id);
        $bannerButton->update(['status' => 2]);

        return redirect()->route('admin.banner_button.index')->with('success', 'Button deleted successfully.');
    }
}