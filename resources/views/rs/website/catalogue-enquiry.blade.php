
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
                    <form method="POST"  action="{{ route('rs.product.getcatalogue') }}">
                        @csrf
                        <div class="row">
                            <div class="col-12 col-md-6 mb-4">
                                <select required name ="product_id" id ="catalouge-download-product_id" class="form-control form-select">
                                    <option selected disabled>اختر المنتجات</option>
                                       @foreach($productList as $key => $productItem)
                                    <option value="{{ $productItem->id }}"> {{ $productItem->title_rs }}</option>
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
                                    <option selected disabled>اختر العلامات التجارية</option>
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
                        <x-text-input required placeholder="أدخل اسمك" id="name" class="form-control" type="text" name="name" autofocus value="{{ old('name') }}"/>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    
                    
    <div class="col-12 col-md-6 mb-4">
                        <x-text-input required placeholder="أدخل بريدك الإلكتروني" id="email" class="form-control" type="text" name="email" autofocus value="{{ old('email') }}"/>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    
                    
                           <div class="col-12">
                        <x-primary-button class="btn btn-primary w-50 ">
                            <span>Download</span>
                        </x-primary-button>
                    </div>
                        </div>
                    </form>
    
                </div>
            </div>
            