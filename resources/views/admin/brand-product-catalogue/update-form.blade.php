
{{-- <section>
    <form method="POST" action="{{ route('admin.brand-product-catalogue.update', $data->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="mt-4">
            <label for="brand_id">Brand</label>
            <select class="form-control" name="brand_id" id="brand_id">
                <option value="" selected>Select any brand</option>
                @foreach ($brandList as $key => $val)
                    <option value="{{ $key }}" {{ $data->brand_id == $key ? 'selected' : '' }}>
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
            <select class="form-control" name="product_id" id="product_id">
                <option value="" selected>Select any product</option>
                @foreach ($productList as $key => $item)
                    @if (is_array($item) && isset($item['title']) && isset($item['children']))
                        <optgroup label="{{ $item['title'] }}">
                            @foreach ($item['children'] as $childKey => $childTitle)
                                <option value="{{ $childKey }}" 
                                    {{ $data->product_id == $childKey ? 'selected' : '' }}>
                                    {{ $childTitle }}
                                </option>
                            @endforeach
                        </optgroup>
                    @else
                        <option value="{{ $key }}" 
                            {{ $data->product_id == $key ? 'selected' : '' }}>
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
            
            @if(!empty($data->filename))
                <a href='{{ url("/uploads") }}/{{ $data->filename }}' target="_blank">
                    Download
                </a>
            @endif
        </div>

        <div class="mt-4">
            <label for="status">Publish</label>
            <input id="status" class="block mt-1" type="checkbox" name="status" 
                {{ old('status', $data->status) ? 'checked="checked"' : '' }} autofocus />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">
                Update
            </x-primary-button>
        </div>
    </form>
</section> --}}

<section>
    <form method="POST" action="{{ route('admin.brand-product-catalogue.update', $data->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <!-- Brand Select -->
        <div class="mt-4">
            <label for="brand_id">Brand</label>
            <select class="form-control" name="brand_id" id="brand_id">
                <option value="" selected>Select any brand</option>
                @foreach ($brandList as $key => $val)
                    <option value="{{ $key }}" @if(old('brand_id', $data->brand_id) == $key) selected @endif>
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
        
        <!-- Parent Product Select -->
        <div class="mt-4">
            <label for="product_id">Parent Product</label>
            <select class="form-control" name="product_id" id="product_id" required>
                <option value="" selected>Select a parent product</option>
                @foreach ($productList as $prodId => $productData)
                    <option value="{{ $prodId }}"
                        @if(old('product_id', $data->product_id) == $prodId)
                            selected
                        @endif>
                        {{ $productData['title'] }}
                    </option>
                @endforeach
            </select>
            @error('product_id')
                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                </ul>
            @enderror
        </div>
        
        <!-- Optional Sub-Product Select -->
        <div class="mt-4">
            <label for="sub_product_id">Sub-Product (optional)</label>
            <select class="form-control" name="sub_product_id" id="sub_product_id">
                <option value="">No sub-product</option>
                @foreach ($productList as $prodId => $productData)
                    @if (!empty($productData['sub_products']))
                        <optgroup label="{{ $productData['title'] }}">
                            @foreach ($productData['sub_products'] as $subProdId => $subProdTitle)
                                <option value="{{ $subProdId }}"
                                    @if(old('sub_product_id', $data->sub_product_id) == $subProdId)
                                        selected
                                    @endif>
                                    {{ $subProdTitle }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </select>
            @error('sub_product_id')
                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                </ul>
            @enderror
        </div>
        
        <!-- File Input -->
        <div class="mt-4">
            <x-input-label for="filename" :value="__('Catalogue')" />
            <x-file-input name="filename" id="filename" />
            <x-input-error :messages="$errors->get('filename')" class="mt-2" />
        </div>
        
        <!-- Publish Checkbox -->
        <div class="mt-4">
            <label for="status">Publish</label>
            <input id="status" class="block mt-1" type="checkbox" name="status" 
                   @if(old('status', $data->status)) checked="checked" @endif autofocus />
        </div>
        
        <!-- Submit Button -->
        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">
                Update
            </x-primary-button>
        </div>
    </form>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // (Optional) If you want to clear the sub-product selection when the parent changes:
    const parentSelect = document.getElementById('product_id');
    const subSelect = document.getElementById('sub_product_id');

    parentSelect.addEventListener('change', function() {
        subSelect.selectedIndex = 0;
    });
});
</script>
@endpush






