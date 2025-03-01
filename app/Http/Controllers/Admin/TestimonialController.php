<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTestimonialRequest;
use App\Http\Requests\Admin\UpdateTestimonialRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonial = Testimonial::where('status', '!=', 2)->get();
        return view('admin.testimonial.index', ['testimonial' => $testimonial]);
    }

    public function create()
    {
        return view('admin.testimonial.create');
    }

    public function store(StoreTestimonialRequest $request)
    {
        // Prepare data for testimonial creation
        $testimonialData = [
            'name' => $request->name,
            'name_ar' => $request->name_ar,
            'slug' => $request->slug,
            'position' => $request->position,
            'position_ar' => $request->position_ar,
            'short_description' => $request->short_description,
            'short_description_ar' => $request->short_description_ar,
            'status' => $request->has('status') ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $testimonialData['image'] = $this->storeFile($request->file('image'), 'testimonial');
        }
        if ($request->hasFile('image_ar')) {
            $testimonialData['image_ar'] = $this->storeFile($request->file('image_ar'), 'testimonial');
        }

        // Handle Logo Upload
        if ($request->hasFile('logo')) {
            $testimonialData['logo'] = $this->storeFile($request->file('logo'), 'testimonial');
        }
        if ($request->hasFile('logo_ar')) {
            $testimonialData['logo_ar'] = $this->storeFile($request->file('logo_ar'), 'testimonial');
        }

        // Create the testimonial record in the database
        Testimonial::create($testimonialData);

        return redirect(route('admin.testimonial'))->with('success', 'Testimonial created successfully.');
    }

    public function edit($id)
    {
        // Retrieve the testimonial by ID
        $data = Testimonial::find($id);
        
        // Pass the testimonial data to the view
        return view('admin.testimonial.edit', compact('data'));
    }
    


    public function update($id, Request $request)
    {
        $input = $request->all();

        // Find the testimonial by ID
        $data = Testimonial::find($id);
        
        // Update the testimonial data
        $data->update([
            'name' => $input['name'],
            'name_ar' => $input['name_ar'],
            'slug' => $input['slug'],
            'position' => $input['position'],
            'position_ar' => $input['position_ar'],
            'short_description' => $input['short_description'],
            'short_description_ar' => $input['short_description_ar'],
            'status' => (isset($input['status']))?1:0,
            'updated_at' => now(),
        ]);

        // Handle Image update
        if ($request->hasFile('image')) {
            $this->updateAttachment('image', $request->file('image'), $data);
        }
        if ($request->hasFile('image_ar')) {
            $this->updateAttachment('image_ar', $request->file('image_ar'), $data);
        }

        // Handle Logo update
        if ($request->hasFile('logo')) {
            $this->updateAttachment('logo', $request->file('logo'), $data);
        }
        if ($request->hasFile('logo_ar')) {
            $this->updateAttachment('logo_ar', $request->file('logo_ar'), $data);
        }

        return redirect()->route('admin.testimonial')
            ->with('success', 'Testimonial has been updated successfully');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::find($id);

        // Soft delete the testimonial by updating its status to 2
        $testimonial->update([
            'status' => 2,
        ]);

        return redirect()->route('admin.testimonial')
            ->with('success', 'Testimonial deleted successfully');
    }

    // Function to store the uploaded file (image or logo)
    protected function storeFile($file, $folder)
    {
        $filename = Str::random(25) . '.' . $file->extension();
        $path = "$folder/$filename";
        Storage::disk('public')->put($path, file_get_contents($file));
        return $path;
    }

    // Function to update the uploaded file (image or logo)
    protected function updateAttachment($attribute, $file, $testimonial)
    {
        // Remove old file if exists (optional)
        if ($testimonial->$attribute) {
            Storage::disk('public')->delete($testimonial->$attribute);
        }

        $filename = Str::random(25) . '.' . $file->extension();
        $path = "testimonial/$filename";
        Storage::disk('public')->put($path, file_get_contents($file));

        // Update the testimonial record with new file path
        $testimonial->update([$attribute => $path]);
    }
}
