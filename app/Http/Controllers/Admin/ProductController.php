<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $list = Product::where('status', '!=', 2)->get();
        
        
        return view('admin.product.index', ['list' => $list]);
        
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        $brands = Brand::where('status', '!=', 2)->get();
        
        
        $brandList = [];
        
        foreach($brands as $brandItem){
            $brandList[$brandItem['id']] = $brandItem['title'];
        }
        
        return view('admin.product.create', ['brandList' => $brandList]);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $banner = Product::create([
            'title'       => $request->title,
            'slug'       => $request->slug,
            'title_ar'       => $request->title_ar,
            'title_rs'       => $request->title_rs,
            'short_description' => $request->short_description,
            'short_description_ar' => $request->short_description_ar,
            'short_description_rs' => $request->short_description_rs,
            'description' => $request->description,
            'description_ar' => $request->description_ar,
            'description_rs' => $request->description_rs,
            'banner_title' => $request->banner_title,
            'banner_title_ar' => $request->banner_title_ar,
            'banner_title_rs' => $request->banner_title_rs,
            'our_brand_description' => $request->our_brand_description,
            'our_brand_description_ar' => $request->our_brand_description_ar,
            'our_brand_description_rs' => $request->our_brand_description_rs,
            'partner_brand_description' => $request->partner_brand_description,
            'partner_brand_description_ar' => $request->partner_brand_description_ar,
            'partner_brand_description_rs' => $request->partner_brand_description_rs,
            'priority' => (!empty($request->priority))?$request->priority:1,
            'status' => (isset($request->status))?1:0,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        
        
        if ($request->file('image')) {
            $this->storeAttachment('image', $request, $banner);
        }
        
        if ($request->file('image_ar')) {
            $this->storeAttachment('image_ar', $request, $banner);
        }
        if ($request->file('image_rs')) {
            $this->storeAttachment('image_rs', $request, $banner);
        }
        
        if ($request->file('background_image')) {
            $this->storeAttachment('background_image', $request, $banner);
        }
        
        if ($request->file('background_image_ar')) {
            $this->storeAttachment('background_image_ar', $request, $banner);
        }
        if ($request->file('background_image_rs')) {
            $this->storeAttachment('background_image_rs', $request, $banner);
        }
        
        if ($request->file('banner')) {
            $this->storeAttachment('banner', $request, $banner);
        }
        
        if ($request->file('banner_ar')) {
            $this->storeAttachment('banner_ar', $request, $banner);
        }
        if ($request->file('banner_rs')) {
            $this->storeAttachment('banner_rs', $request, $banner);
        }
        
        
        if ($request->file('home_background_image')) {
            $this->storeAttachment('home_background_image', $request, $banner);
        }
        
        if ($request->file('home_background_image_ar')) {
            $this->storeAttachment('home_background_image_ar', $request, $banner);
        }
        if ($request->file('home_background_image_rs')) {
            $this->storeAttachment('home_background_image_rs', $request, $banner);
        }
        
        return redirect(route('admin.product'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $brands = Brand::where('status', '!=', 2)->get();
        
        
        $brandList = [];
        
        foreach($brands as $brandItem){
            $brandList[$brandItem['id']] = $brandItem['title'];
        }
        
        
        $data = Product::find($id);
        
        return view('admin.product.edit', ['data' => $data, 'brandList' => $brandList]);
        
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update($id, UpdateProductRequest $request)
    {
        
        $input = $request->all();

        $product = Product::find($id);
        $product->update([
            'title'       => $input['title'],
            'slug'       => $input['slug'],
            'title_ar'       => $input['title_ar'],
            'title_rs'       => $input['title_rs'],
            'short_description' => $input['short_description'],
            'short_description_ar' => $input['short_description_ar'],
            'short_description_rs' => $input['short_description_rs'],
            'description' => $input['description'],
            'description_ar' => $input['description_ar'],
            'description_rs' => $input['description_rs'],
            'banner_title' => $input['banner_title'],
            'banner_title_ar' => $input['banner_title_ar'],
            'banner_title_rs' => $input['banner_title_rs'],
            'our_brand_description' => $input['our_brand_description'],
            'our_brand_description_ar' => $input['our_brand_description_ar'],
            'our_brand_description_rs' => $input['our_brand_description_rs'],
            'partner_brand_description' => $input['partner_brand_description'],
            'partner_brand_description_ar' => $input['partner_brand_description_ar'],
            'partner_brand_description_rs' => $input['partner_brand_description_rs'],
            'priority' => $input['priority'],
            'status' => (isset($input['status']))?1:0,
            'updated_at' => time(),
            
        ]);
        
        if (!empty($input['image'])) {
            $this->updateAttachment('image', $input['image'], $product);
        }
        
        if (!empty($input['image_ar'])) {
            $this->updateAttachment('image_ar', $input['image_ar'], $product);
        }
        if (!empty($input['image_rs'])) {
            $this->updateAttachment('image_rs', $input['image_rs'], $product);
        }
        
        if (!empty($input['banner'])) {
            $this->updateAttachment('banner', $input['banner'], $product);
        }
        
        if (!empty($input['banner_ar'])) {
            $this->updateAttachment('banner_ar', $input['banner_ar'], $product);
        }
        if (!empty($input['banner_rs'])) {
            $this->updateAttachment('banner_rs', $input['banner_rs'], $product);
        }
        
        if (!empty($input['background_image'])) {
            $this->updateAttachment('background_image', $input['background_image'], $product);
        }
        
        
        if (!empty($input['home_background_image'])) {
            $this->updateAttachment('home_background_image', $input['home_background_image'], $product);
        }
        
        
        if (!empty($input['home_background_image_ar'])) {
            $this->updateAttachment('home_background_image_ar', $input['home_background_image'], $product);
        }
        if (!empty($input['home_background_image_rs'])) {
            $this->updateAttachment('home_background_image_rs', $input['home_background_image'], $product);
        }
        
        
        return redirect()->route('admin.product')
                    ->with('success','Product updated successfully');
        
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $homeBanner = Product::find($id);
        
        $homeBanner->update([
            'status'       => 2,
        ]);
        
        return redirect()->route('admin.product')
        ->with('success','Product deleted successfully');
        
    }
    
    protected function storeAttachment($attribute, $request, $homeBanner)
    {
        $ext      = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = str::random(25);
        $path     = "product/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }
    
    protected function updateAttachment($attribute, $request, $homeBanner)
    {
        $ext = $request->extension();
        $contents = file_get_contents($request);
        $filename = str::random(25);
        $path     = "product/$filename.$ext";
        Storage::disk('public')->put($path, $contents);
        $homeBanner->update([$attribute => $path]);
    }


// class ProductController extends Controller
// {
//     /**
//      * Display a listing of the resource.
//      */
//     public function index()
//     {
//         $list = Product::where('status', '!=', 2)->get();
//         return view('admin.product.index', ['list' => $list]);
//     }

//     /**
//      * Show the form for creating a new resource.
//      */
//     public function create()
//     {
//         $brands = Brand::where('status', '!=', 2)->get();
//         $brandList = [];
//         foreach ($brands as $brandItem) {
//             $brandList[$brandItem['id']] = $brandItem['title'];
//         }
//         return view('admin.product.create', ['brandList' => $brandList]);
//     }

//     /**
//      * Store a newly created resource in storage.
//      */
//     public function store(StoreProductRequest $request)
//     {
//         $product = Product::create([
//             'title'       => $request->title,
//             'slug'        => $request->slug,
//             'title_ar'    => $request->title_ar,
//             'title_rs'    => $request->title_rs,
//             'short_description' => $request->short_description,
//             'short_description_ar' => $request->short_description_ar,
//             'short_description_rs' => $request->short_description_rs,
//             'description' => $request->description,
//             'description_ar' => $request->description_ar,
//             'description_rs' => $request->description_rs,
//             'banner_title' => $request->banner_title,
//             'banner_title_ar' => $request->banner_title_ar,
//             'banner_title_rs' => $request->banner_title_rs,
//             'our_brand_description' => $request->our_brand_description,
//             'our_brand_description_ar' => $request->our_brand_description_ar,
//             'our_brand_description_rs' => $request->our_brand_description_rs,
//             'partner_brand_description' => $request->partner_brand_description,
//             'partner_brand_description_ar' => $request->partner_brand_description_ar,
//             'partner_brand_description_rs' => $request->partner_brand_description_rs,
//             'priority' => (!empty($request->priority)) ? $request->priority : 1,
//             'status' => (isset($request->status)) ? 1 : 0,
//             'created_at' => now(),
//             'updated_at' => now(),
//         ]);
    
//         // Handle attachments
//         $this->handleAttachments($request, $product);
    
//         // Sync sub-products correctly
//         if (!empty($request->sub_products)) {
//             $product->subProducts()->sync($request->sub_products);
//         }
    
//         return redirect(route('admin.product'))->with('success', 'Product created successfully!');
//     }
    
//     /**
//      * Show the form for editing the specified resource.
//      */
//     public function edit($id)
//     {
//         $brands = Brand::where('status', '!=', 2)->get();
//         $brandList = [];
//         foreach ($brands as $brandItem) {
//             $brandList[$brandItem['id']] = $brandItem['title'];
//         }

//         $data = Product::find($id);

//         // Decode sub-products JSON to an array
//         $subProducts = json_decode($data->sub_products, true);

//         return view('admin.product.edit', [
//             'data' => $data,
//             'brandList' => $brandList,
//             'subProducts' => $subProducts,
//         ]);
//     }

//     /**
//      * Update the specified resource in storage.
//      */
//     public function update($id, UpdateProductRequest $request)
//     {
//         $product = Product::find($id);
    
//         $product->update([
//             'title'       => $request->title,
//             'slug'        => $request->slug,
//             'title_ar'    => $request->title_ar,
//             'title_rs'    => $request->title_rs,
//             'short_description' => $request->short_description,
//             'short_description_ar' => $request->short_description_ar,
//             'short_description_rs' => $request->short_description_rs,
//             'description' => $request->description,
//             'description_ar' => $request->description_ar,
//             'description_rs' => $request->description_rs,
//             'banner_title' => $request->banner_title,
//             'banner_title_ar' => $request->banner_title_ar,
//             'banner_title_rs' => $request->banner_title_rs,
//             'our_brand_description' => $request->our_brand_description,
//             'our_brand_description_ar' => $request->our_brand_description_ar,
//             'our_brand_description_rs' => $request->our_brand_description_rs,
//             'partner_brand_description' => $request->partner_brand_description,
//             'partner_brand_description_ar' => $request->partner_brand_description_ar,
//             'partner_brand_description_rs' => $request->partner_brand_description_rs,
//             'priority' => $request->priority,
//             'status' => (isset($request->status)) ? 1 : 0,
//             'updated_at' => now(),
//         ]);
    
//         // Handle attachments
//         $this->handleAttachments($request, $product);
    
//         // Sync sub-products correctly
//         if (!empty($request->sub_products)) {
//             $product->subProducts()->sync($request->sub_products);
//         } else {
//             $product->subProducts()->detach(); // Remove any previous sub-products
//         }
    
//         return redirect()->route('admin.product')->with('success', 'Product updated successfully!');
//     }
    

//     /**
//      * Remove the specified resource from storage.
//      */
//     public function destroy($id)
//     {
//         $product = Product::find($id);
//         $product->update(['status' => 2]);
//         return redirect()->route('admin.product')
//             ->with('success', 'Product deleted successfully!');
//     }

//     /**
//      * Handle file attachments for store and update.
//      */
//     protected function handleAttachments($request, $product)
//     {
//         $fields = [
//             'image', 'image_ar', 'image_rs',
//             'background_image', 'background_image_ar', 'background_image_rs',
//             'banner', 'banner_ar', 'banner_rs',
//             'home_background_image', 'home_background_image_ar', 'home_background_image_rs'
//         ];

//         foreach ($fields as $field) {
//             if ($request->file($field)) {
//                 $this->storeAttachment($field, $request, $product);
//             }
//         }
//     }

//     /**
//      * Store the file attachment.
//      */
//     protected function storeAttachment($attribute, $request, $product)
//     {
//         $ext = $request->file($attribute)->extension();
//         $contents = file_get_contents($request->file($attribute));
//         $filename = Str::random(25);
//         $path = "product/$filename.$ext";
//         Storage::disk('public')->put($path, $contents);
//         $product->update([$attribute => $path]);
//     }
}
