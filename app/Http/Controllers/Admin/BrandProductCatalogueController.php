<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\BrandProductCatalogue;
use App\Models\Product;
use App\Models\ProductSubProduct;
use App\Http\Requests\Admin\StoreBrandProductCatalogueRequest;
use App\Http\Requests\Admin\StoreBrandCatalogueRequest;
use App\Http\Requests\Admin\UpdateBrandProductCatalogueRequest;


// class BrandProductCatalogueController extends Controller
// {
//     /**
//      * Display a listing of the resource.
//      */
//     public function index()
//     {
//         $list = BrandProductCatalogue::where('status', '!=', 2)->get();
        
//         return view('admin.brand-product-catalogue.index', ['list' => $list]);
        
//     }
    
//     // /**
//     //  * Show the form for creating a new resource.
//     //  */
//     public function create()
//     {
//         $brands = Brand::where('status', '!=', 2)->get();
        
//         $products = Product::where('status', '!=', 2)->get();
        
       
//         $brandList = [];
        
//         foreach($brands as $brandItem){
//             $brandList[$brandItem['id']] = $brandItem['title'];
//         }
        
        
//         $productList = [];
        
//         foreach($products as $productItem){
//             $productList[$productItem['id']] = $productItem['title'];
//         }
        
//         return view('admin.brand-product-catalogue.create', ['brandList' => $brandList, 'productList' => $productList]);
//     }

    
//     /**
//      * Store a newly created resource in storage.
//      */
//     public function store(StoreBrandProductCatalogueRequest $request)
//     {
        
//         $data = BrandProductCatalogue::create([
//             'brand_id'       => $request->brand_id,
//             'product_id'       => $request->product_id,
//             'status' => (isset($request->status))?1:0,
//             'created_at' => time(),
//             'updated_at' => time(),
//         ]);
        
//         if ($request->file('filename')) {
//             $this->storeAttachment('filename', $request, $data);
//         }
        
//         return redirect(route('admin.brand-product-catalogue'));
//     }
    
    
    
//     /**
//      * Show the form for editing the specified resource.
//      */
//     public function edit($id)
//     {
        
//         $data = BrandProductCatalogue::find($id);
        
        
//         $brands = Brand::where('status', '!=', 2)->get();
        
//         $products = Product::where('status', '!=', 2)->get();
        
        
//         $brandList = [];
        
//         foreach($brands as $brandItem){
//             $brandList[$brandItem['id']] = $brandItem['title'];
//         }
        
        
//         $productList = [];
        
//         foreach($products as $productItem){
//             $productList[$productItem['id']] = $productItem['title'];
//         }
        
//         return view('admin.brand-product-catalogue.edit',['data' => $data, 'brandList' => $brandList, 'productList' => $productList]);
        
//     }
    
//     /**
//      * Update the specified resource in storage.
//      */
//     public function update($id, UpdateBrandProductCatalogueRequest $request)
//     {
        
        
//         $input = $request->all();

//         $data= BrandProductCatalogue::find($id);
        
//         $data->update([
//             'brand_id'       => $input['brand_id'],
//             'product_id'       => $input['product_id'],
//             'status' => (isset($input['status']))?1:0,
//             'updated_at' => time(),
            
//         ]);
        
//         if (!empty($input['filename'])) {
//             $this->updateAttachment('filename', $input['filename'], $data);
//         }
        
        
//         return redirect()->route('admin.brand-product-catalogue')
//         ->with('success','Catalogue has been updated successfully');
        
//     }
    
//     /**
//      * Remove the specified resource from storage.
//      */
//     public function destroy($id)
//     {
//         $data = BrandProductCatalogue::find($id);
        
//         $data->delete();
        
//         return redirect()->route('admin.brand-product-catalogue')
//         ->with('success','Catalogue deleted successfully');
        
//     }
    
   
//     protected function storeAttachment($attribute, $request, $homeBanner)
//     {
//         $ext      = $request->file($attribute)->extension();
//         $contents = file_get_contents($request->file($attribute));
//         $filename = str::random(25);
//         $path     = "brand_product_catalogue/$filename.$ext";
//         Storage::disk('public')->put($path, $contents);
//         $homeBanner->update([$attribute => $path]);
//     }
    
//     protected function updateAttachment($attribute, $request, $homeBanner)
//     {
//         $ext = $request->extension();
//         $contents = file_get_contents($request);
//         $filename = str::random(25);
//         $path     = "brand_product_catalogue/$filename.$ext";
//         Storage::disk('public')->put($path, $contents);
//         $homeBanner->update([$attribute => $path]);
//     }


class BrandProductCatalogueController extends Controller
{
    public function index()
    {
        $list = BrandProductCatalogue::with(['product', 'subProduct'])
            ->where('status', '!=', 2)
            ->get();

        return view('admin.brand-product-catalogue.index', ['list' => $list]);
    }

    public function create()
    {
        $brands = Brand::where('status', '!=', 2)->get();
        $products = Product::with('subProducts')->where('status', '!=', 2)->get();

        $brandList = $brands->pluck('title', 'id')->toArray();

        $productList = [];

        // foreach ($products as $product) {
        //     $productEntry = [
        //         'title'       => $product->title,
        //         'sub_products'=> $product->subProducts->mapWithKeys(fn($sp) => [
        //             $sp->id => $sp->title_1
        //         ])->toArray()
        //     ];

        //     $productList[$product->id] = $productEntry;
        // }
        foreach ($products as $product) {
            $productEntry = [
                'title'       => $product->title,
                'sub_products'=> $product->subProducts->flatMap(function ($sp) {
                    $subProductsArray = [];
                    
                    // Add title_1 as a separate entry
                    if (!empty($sp->title_1)) {
                        $subProductsArray['sub_' . $sp->id . '_1'] = $sp->title_1;
                    }
                    
                    // Add title_2 as a separate entry if it's not null
                    if (!empty($sp->title_2)) {
                        $subProductsArray['sub_' . $sp->id . '_2'] = $sp->title_2;
                    }
                    
                    return $subProductsArray;
                })->toArray()
            ];
        
            $productList[$product->id] = $productEntry;
        }
        
        
        

        return view('admin.brand-product-catalogue.create', [
            'brandList'   => $brandList,
            'productList' => $productList
        ]);
    }
    
    public function store(StoreBrandProductCatalogueRequest $request)
    {
        $productId = $request->product_id;
        $subProductId = null;

        // Check if the selected value indicates a sub-product.
        // if (strpos($productId, 'sub_') === 0) {
        //     $subProductId = str_replace('sub_', '', $productId);
        //     $parentProduct = ProductSubProduct::findOrFail($subProductId);
        //     $productId = $parentProduct->product_id;
        // }

        if (strpos($productId, 'sub_') === 0) {
            $subProductId = str_replace('sub_', '', $productId);
        
            // Check if the sub-product ID contains '_', if yes, split and take the first part.
            if (str_contains($subProductId, '_')) {
                $subProductId = explode('_', $subProductId)[0];
            }
        
            $parentProduct = ProductSubProduct::findOrFail($subProductId);
            $productId = $parentProduct->product_id;
        }
        

        $data = BrandProductCatalogue::create([
            'brand_id'       => $request->brand_id,
            'product_id'     => $productId,
            'sub_product_id' => $subProductId,
            'status'         => $request->has('status') ? 1 : 0,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // File attachment handling.
        if ($request->file('filename')) {
            $this->storeAttachment('filename', $request, $data);
        }

        return redirect()->route('admin.brand-product-catalogue')
        ->with('success', 'Catalogue created successfully');
    
    }

    public function edit($id)
    {
        $data = BrandProductCatalogue::findOrFail($id);
        $brands = Brand::where('status', '!=', 2)->get();
        $products = Product::with('subProducts')->where('status', '!=', 2)->get();

        $brandList = $brands->pluck('title', 'id')->toArray();

        $productList = [];
        foreach ($products as $product) {
            $productList[$product->id] = [
                'title'       => $product->title,
                'sub_products'=> $product->subProducts->mapWithKeys(fn($sp) => [
                    'sub_' . $sp->id => $sp->title_1
                ])->toArray()
            ];
        }

        return view('admin.brand-product-catalogue.edit', [
            'data'       => $data,
            'brandList'  => $brandList,
            'productList'=> $productList
        ]);
    }

    public function update(UpdateBrandProductCatalogueRequest $request, $id)
    {
        $data = BrandProductCatalogue::findOrFail($id);
        $productId = $request->product_id;
        $subProductId = $request->sub_product_id; // This comes from the form
    
        // If the sub_product_id field value starts with "sub_", remove it:
        if ($subProductId && str_starts_with($subProductId, 'sub_')) {
            $subProductId = str_replace('sub_', '', $subProductId);
        }
    
        $data->update([
            'brand_id'       => $request->brand_id,
            'product_id'     => $productId,         // Parent product remains numeric
            'sub_product_id' => $subProductId,      // Now this will be a pure integer (or null)
            'status'         => $request->has('status') ? 1 : 0,
            'updated_at'     => now(),
        ]);
    
        if ($request->file('filename')) {
            $this->updateAttachment('filename', $request->file('filename'), $data);
        }
    
        return redirect()->route('admin.brand-product-catalogue')
    ->with('success', 'Catalogue deleted successfully');
  
    }
    
    
    

    public function destroy($id)
    {
        $data = BrandProductCatalogue::findOrFail($id);
        $data->delete();

        return redirect()->route('admin.brand-product-catalogue')
        ->with('success', 'Catalogue deleted successfully');
    
    }

    protected function storeAttachment($attribute, $request, $model)
    {
        $ext = $request->file($attribute)->extension();
        $contents = file_get_contents($request->file($attribute));
        $filename = Str::random(25);
        $path = "brand_product_catalogue/$filename.$ext";

        Storage::disk('public')->put($path, $contents);
        $model->update([$attribute => $path]);
    }

    protected function updateAttachment($attribute, $file, $model)
    {
        $ext = $file->extension();
        $contents = file_get_contents($file);
        $filename = Str::random(25);
        $path = "brand_product_catalogue/$filename.$ext";

        Storage::disk('public')->put($path, $contents);
        $model->update([$attribute => $path]);
    }
    
}