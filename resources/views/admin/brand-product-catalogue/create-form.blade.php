{{-- <section>

   <form method="POST" action="{{ route('admin.brand-product-catalogue.store') }}" enctype="multipart/form-data">
                @csrf
                            <div class="mt-4">
    <label for ="brand_id">Brand</label>
                <select  class="form-control" name="brand_id" id = "brand_id">
    <option value="" selected>Select any brand</option>
    @foreach ($brandList as $key => $val)
       @if (old('brand_id') == $key)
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
    
product original dropdown

              <div class="mt-4">
    <label for ="product_id">Product</label>
                <select  class="form-control" name="product_id" id = "product_id">
    <option value="" selected>Select any product</option>
    @foreach ($productList as $key => $val)
       @if (old('product_id') == $key)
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



    product dropdown with tyre subdropdown


    <div class="mt-4">
        <label for="product_id">Product</label>
        <select class="form-control" name="product_id" id="product_id">
            <option value="" selected>Select any product</option>
            @foreach ($productList as $key => $item)
                @if (is_array($item) && isset($item['title']) && isset($item['children']))
                    <optgroup label="{{ $item['title'] }}">
                        @foreach ($item['children'] as $childKey => $childTitle)
                            <option value="{{ $childKey }}" {{ old('product_id') == $childKey ? 'selected' : '' }}>
                                {{ $childTitle }}
                            </option>
                        @endforeach
                    </optgroup>
                @else
                    <option value="{{ $key }}" {{ old('product_id') == $key ? 'selected' : '' }}>
                        {{ $item }}
                    </option>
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
                    <x-input-label for="filename" :value="__('Catalogue')" />
                    <x-file-input name="filename" id="filename" />
                    <x-input-error :messages="$errors->get('filename')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="status" >Publish</label>
                    <input id="status" class="block mt-1" type="checkbox" name="status" @if(old('status')) checked ="checked" @endif autofocus />
                </div>

                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="ml-3">
                        Create
                    </x-primary-button>
                </div>
            </form>
            
</section>
 --}}



 <section>
    <form method="POST" action="{{ route('admin.brand-product-catalogue.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mt-4">
            <label for="brand_id">Brand</label>
            <select class="form-control" name="brand_id" id="brand_id">
                <option value="" selected>Select any brand</option>
                @foreach ($brandList as $key => $val)
                    <option value="{{ $key }}" @if(old('brand_id') == $key) selected @endif>
                        {{ $val }}
                    </option>
                @endforeach
            </select>
            @error('brand_id')
                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                </ul>
            @enderror
        </div>
    
        <div class="mt-4">
            <label for="product_id">Product</label>
            {{-- <select class="form-control" name="product_id" id="product_id" required>
                <option value="">Select any product</option>
                @foreach ($productList as $productId => $productData)
                    <option value="{{ $productId }}" @if(old('product_id') == $productId) selected @endif>
                        {{ $productData['title'] }}
                    </option>
                    @if (!empty($productData['sub_products']))
                        @foreach ($productData['sub_products'] as $subProductId => $subProductTitle)
                            <option value="sub_{{ $subProductId }}" @if(old('product_id') == 'sub_' . $subProductId) selected @endif>
                                &nbsp;&nbsp;&#8627; {{ $subProductTitle }}
                            </option>
                        @endforeach
                    @endif
                @endforeach
            </select> --}}
            
            <select class="form-control" name="product_id" id="product_id" required>
                <option value="">Select any product</option>
                @foreach ($productList as $productId => $productData)
                    <option value="{{ $productId }}" @if(old('product_id') == $productId) selected @endif>
                        {{ $productData['title'] }}
                    </option>
                    @if (!empty($productData['sub_products']))
                        @foreach ($productData['sub_products'] as $subProductId => $subProductTitle)
                            <option value="{{ $subProductId }}" @if(old('product_id') == $subProductId) selected @endif>
                                &nbsp;&nbsp;&#8627; {{ $subProductTitle }}
                            </option>
                        @endforeach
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
            <x-input-label for="filename" :value="__('Catalogue')" />
            <x-file-input name="filename" id="filename" />
            <x-input-error :messages="$errors->get('filename')" class="mt-2" />
        </div>
    
        <div class="mt-4">
            <label for="status">Publish</label>
            <input id="status" class="block mt-1" type="checkbox" name="status" @if(old('status')) checked="checked" @endif autofocus />
        </div>
    
        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">
                Create
            </x-primary-button>
        </div>
    </form>
</section>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.getElementById('product_id');
    productSelect.addEventListener('change', function() {
        const selectedValue = this.value;
        if (selectedValue.startsWith('sub_')) {
            const subProductId = selectedValue.split('_')[1];
            console.log('Selected sub-product ID:', subProductId);
        }
    });
});
</script>
@endpush
