
{{-- <div class="container-sm">

@if (session('success_catalogue'))
    <div class="col-sm-12">
        <div class="alert  alert-success alert-dismissible fade show" role="alert">
            {{ session('success_catalogue') }}
        </div>
    </div>
@endif

@if (session('error_catalogue'))
    <div class="col-sm-12">
        <div class="alert  alert-danger alert-dismissible fade show" role="alert">
            {{ session('error_catalogue') }}
        </div>
    </div>
@endif
    
            <div class="form-group">
                <form method="POST"  action="{{ route('product.getcatalogue') }}">
					@csrf
                    <div class="row">
                        <div class="col-12 col-md-6 mb-4">
                            <select required name ="product_id" id ="catalouge-download-product_id" class="form-control form-select">
                                <option selected disabled>-- Select Products --</option>
                               	@foreach($productList as $key => $productItem)
                                <option value="{{ $productItem->id }}"> {{ $productItem->title }}</option>
                                @endforeach
                            </select>
                            @error('product_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
                        </div>
                        
                        <div class="col-12 col-md-6 mb-4">
                            <select required name ="brand_id" id ="catalouge-download-brand_id" class="form-control form-select">
                                <option selected disabled>-- Select Brands --</option>
                               <!-- 	@foreach($brandList as $key => $brandItem)
                              @if(!in_array($brandItem->id, [11, 7, 9, 12]))

                                @continue
                            @endif
                                <option value="{{ $brandItem->id }}"> {{ $brandItem->title }}</option>
                                @endforeach -->
                            </select>
                            @error('brand_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
                        </div>
                        
                         
                        
<div class="col-12 col-md-6 mb-4">
                    <x-text-input required placeholder="Enter your name" id="name" class="form-control" type="text" name="name"  value="{{ old('name') }}"/>
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                
                
<div class="col-12 col-md-6 mb-4">
                    <x-text-input required placeholder="Enter your email" id="email" class="form-control" type="text" name="email"  value="{{ old('email') }}"/>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                
                
                       <div class="col-12 text-center">
                    <x-primary-button class="btn btn-primary w-50 ">
                        <span>Download</span>
                    </x-primary-button>
                </div>
                    </div>
                </form>

            </div>
        </div> --}}
        
        <div class="container-sm">

            @if (session('success_catalogue'))
                <div class="col-sm-12">
                    <div class="alert  alert-success alert-dismissible fade show" role="alert">
                        {{ session('success_catalogue') }}
                    </div>
                </div>
            @endif
            
            @if (session('error_catalogue'))
                <div class="col-sm-12">
                    <div class="alert  alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error_catalogue') }}
                    </div>
                </div>
            @endif
                
                        <div class="form-group">
                            <form method="POST"  action="{{ route('product.getcatalogue') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-12 col-md-6 mb-4">
                                        <select required name="product_id" id="catalouge-download-product_id" class="form-control form-select">
                                            <option selected disabled>-- Select Products --</option>
                                            @foreach($productList as $productItem)
                                            <option value="{{ $productItem->id }}">{{ $productItem->title }}</option>
                                            @foreach($productItem->subProducts as $subProduct)
                                                @if(!empty($subProduct->title_1))
                                                    <option value="sub_{{ $subProduct->id }}_1">
                                                        &nbsp;&nbsp;&#8627; {{ $subProduct->title_1 }}
                                                    </option>
                                                @endif
                                                @if(!empty($subProduct->title_2))
                                                    <option value="sub_{{ $subProduct->id }}_2">
                                                        &nbsp;&nbsp;&#8627; {{ $subProduct->title_2 }}
                                                    </option>
                                                @endif
                                            @endforeach
                                            
                                            @endforeach
                                        </select>
                                        @error('product_id')
                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                                <li>{{ $message }}</li>
                                </ul>
            @enderror
                                    </div>
                                    
                                    <div class="col-12 col-md-6 mb-4">
                                        <select required name ="brand_id" id ="catalouge-download-brand_id" class="form-control form-select">
                                            <option selected disabled>-- Select Brands --</option>
                                           <!-- 	@foreach($brandList as $key => $brandItem)
                                          @if(!in_array($brandItem->id, [11, 7, 9, 12]))
            
                                            @continue
                                        @endif
                                            <option value="{{ $brandItem->id }}"> {{ $brandItem->title }}</option>
                                            @endforeach -->
                                        </select>
                                        @error('brand_id')
                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                                <li>{{ $message }}</li>
                                </ul>
            @enderror
                                    </div>
                                    
                                     
                                    
            <div class="col-12 col-md-6 mb-4">
                                <x-text-input required placeholder="Enter your name" id="name" class="form-control" type="text" name="name"  value="{{ old('name') }}"/>
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>
                            
                            
            <div class="col-12 col-md-6 mb-4">
                                <x-text-input required placeholder="Enter your email" id="email" class="form-control" type="text" name="email"  value="{{ old('email') }}"/>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                            
                            
                                   <div class="col-12 text-center">
                                <x-primary-button class="btn btn-primary w-50 ">
                                    <span>Download</span>
                                </x-primary-button>
                            </div>
                                </div>
                            </form>
            
                        </div>
                    </div>
                    <script>
// In your catalogue-enquiry.blade.php script
document.addEventListener('DOMContentLoaded', function() {
    // Get references to the select elements
    const productSelect = document.getElementById('catalouge-download-product_id');
    const brandSelect = document.getElementById('catalouge-download-brand_id');

    // Add event listener to product select
    productSelect.addEventListener('change', function() {
        const selectedProduct = this.value;
        console.log('Selected product/subproduct:', selectedProduct); // Debug log
        
        // Make AJAX request to get brands for the selected product
        fetch('{{ route('product.get-brand') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: selectedProduct
            })
        })
        .then(response => response.text())
        .then(html => {
            // Update the brand dropdown with the returned HTML
            brandSelect.innerHTML = html;
            brandSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error fetching brands:', error);
        });
    });
});
                        </script>

         {{-- <div class="container-sm">
            @if (session('success_catalogue'))
                <div class="col-sm-12">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success_catalogue') }}
                    </div>
                </div>
            @endif
        
            @if (session('error_catalogue'))
                <div class="col-sm-12">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error_catalogue') }}
                    </div>
                </div>
            @endif
        
            <div class="form-group">
                <form method="POST" action="{{ route('product.getcatalogue') }}">
                    @csrf
                    <div class="row">
                        <!-- Product Dropdown -->
                        <div class="col-12 col-md-6 mb-4">
                            <select name="product_id" id="catalouge-download-product_id" class="form-control form-select" required>
                                <option value="" selected disabled>-- Select Product --</option>
                                @foreach($productList as $productItem)
                                    <option value="{{ $productItem->id }}">{{ $productItem->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-12 col-md-6 mb-4">
                            <select name="sub_product_id" id="catalouge-download-sub_product_id" class="form-control form-select">
                                <option value="" selected>-- Select Sub-Product (Optional) --</option>
                            </select>
                        </div>
                        
                        <div class="col-12 col-md-6 mb-4">
                            <select name="brand_id" id="catalouge-download-brand_id" class="form-control form-select" required>
                                <option value="" selected disabled>-- Select Brand --</option>
                            </select>
                        </div>
        
                        <!-- Name Field -->
                        <div class="col-12 col-md-6 mb-4">
                            <input required placeholder="Enter your name" id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" />
                            @error('name')
                                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                                    <li>{{ $message }}</li>
                                </ul>
                            @enderror
                        </div>
        
                        <!-- Email Field -->
                        <div class="col-12 col-md-6 mb-4">
                            <input required placeholder="Enter your email" id="email" class="form-control" type="text" name="email" value="{{ old('email') }}" />
                            @error('email')
                                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                                    <li>{{ $message }}</li>
                                </ul>
                            @enderror
                        </div>
        
                        <!-- Submit Button -->
                        <div class="col-12 text-center">
                            <button class="btn btn-primary w-50">
                                <span>Download</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        @push('scripts')
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productDropdown = document.getElementById('catalouge-download-product_id');
            const subProductDropdown = document.getElementById('catalouge-download-sub_product_id');
            const brandDropdown = document.getElementById('catalouge-download-brand_id');
        
            // Fetch sub-products and brands when product changes
            productDropdown.addEventListener('change', async function() {
                const productId = this.value;
                
                // Reset dropdowns
                subProductDropdown.innerHTML = '<option value="">-- Select Sub-Product --</option>';
                brandDropdown.innerHTML = '<option value="" selected disabled>-- Select Brand --</option>';
        
                if (productId) {
                    try {
                        // Fetch sub-products
                        const subResponse = await fetch(`/get-sub-products?product_id=${productId}`);
                        const subData = await subResponse.text();
                        subProductDropdown.innerHTML = subData;
        
                        // Fetch brands for main product
                        const brandResponse = await fetch(`/get-brands-by-product?product_id=${productId}`);
                        const brandData = await brandResponse.text();
                        brandDropdown.innerHTML = brandData;
                    } catch (error) {
                        console.error('Error:', error);
                    }
                }
            });
        
            // Fetch brands when sub-product changes
            subProductDropdown.addEventListener('change', async function() {
                const subProductId = this.value.replace('sub_', '');
                brandDropdown.innerHTML = '<option value="" selected disabled>-- Select Brand --</option>';
        
                if (subProductId) {
                    try {
                        const response = await fetch(`/get-brands-by-subproduct?sub_product_id=${subProductId}`);
                        const data = await response.text();
                        brandDropdown.innerHTML = data;
                    } catch (error) {
                        console.error('Error:', error);
                    }
                }
            });
        });
        </script>
        @endpush --}}
        