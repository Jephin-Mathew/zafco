<section>

   
   <form method="POST" action="{{ route('admin.brand-product-warranty-card.update', $data->id) }}" enctype="multipart/form-data">
                @csrf
                
                <div class="mt-4">
    <label for ="country_id">Country</label>
                <select  class="form-control" name="country_id" id = "country_id">
    <option value="" selected>Select any Country</option>
    @foreach ($countryList as $key => $val)
       @if ($data->country_id == $key)
      <option value="{{ $key }}" selected>{{ $val }}</option>
        @else
              <option value="{{ $key }}">{{ $val }}</option>
        @endif
    @endforeach
    </select>
   
    @error('country_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
     
    </div>
    
    
                     <div class="mt-4">
    <label for ="brand_id">Brand</label>
                <select  class="form-control" name="brand_id" id = "brand_id">
    <option value="" selected>Select any brand</option>
    @foreach ($brandList as $key => $val)
       @if ($data->brand_id == $key)
      <option value="{{ $key }}" selected>{{ $val }}</option>
        @else
              <option value="{{ $key }}">{{ $val }}</option>
        @endif
    @endforeach
    </select>
   
    @error('brand_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
     
    </div>
    
    
    <div class="mt-4">
    <label for ="product_id">Product</label>
                <select  class="form-control" name="product_id" id = "product_id">
    <option value="" selected>Select any product</option>
    @foreach ($productList as $key => $val)
       @if ($data->product_id == $key)
      <option value="{{ $key }}" selected>{{ $val }}</option>
        @else
              <option value="{{ $key }}">{{ $val }}</option>
        @endif
    @endforeach
    </select>
   
    @error('product_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
     
    </div>
    
    
                  <div class="mt-4">
    
   
    @error('brand_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
     
    </div>
              
              
                <div class="mt-4">
                    <x-input-label for="filename" :value="__('Warranty Card')" />
                    <x-file-input name="filename" id="filename" />
                    <x-input-error :messages="$errors->get('filename')" class="mt-2" />
                    
                     @if(!empty($data->filename))
                    <a href='{{url("/uploads")}}/{{ $data->filename}}' target="_blank">
                    Download
                    </a>
                    @endif
                    
                </div>
                
                <div class="mt-4">
                    <label for="status" >Publish</label>
                    <input id="status" class="block mt-1" type="checkbox" name="status" @if(old('status')) checked ="checked" @endif autofocus />
                </div>
                

                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="ml-3">
                        Update
                    </x-primary-button>
                </div>
            </form>
            
</section>
