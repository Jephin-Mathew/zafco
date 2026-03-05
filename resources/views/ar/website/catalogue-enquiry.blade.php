{{-- 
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
                <form method="POST"  action="{{ route('ar.product.getcatalogue') }}">
					@csrf
                    <div class="row">
                        <div class="col-12 col-md-6 mb-4">
                            <select required name ="product_id" id ="catalouge-download-product_id" class="form-control form-select">
                                <option selected disabled>اختر المنتجات</option>
                               	@foreach($productList as $key => $productItem)
                                <option value="{{ $productItem->id }}"> {{ $productItem->title_ar }}</option>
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
                
                
                       <div class="col-12 text-center">
                    <x-primary-button class="btn btn-primary w-50 ">
                        <span>تنزيل</span>
                    </x-primary-button>
                </div>
                    </div>
                </form>

            </div>
        </div>
         --}}

         <div class="container-sm">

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
                <form method="POST" action="{{ route('ar.product.getcatalogue') }}">
                    @csrf
                    <div class="row">
                        <!-- قائمة المنتجات -->
                        <div class="col-12 col-md-6 mb-4">
                            <select required name="product_id" id="catalouge-download-product_id" class="form-control form-select">
                                <option selected disabled>-- اختر المنتجات --</option>
                                @foreach($productList as $productItem)
                                    @if($productItem->id == 5)
                                        <!-- عرض المنتج رقم 5 كخيار رئيسي -->
                                        <option value="{{ $productItem->id }}">{{ $productItem->title_ar }}</option>
                                        <!-- تضمين المنتجات 8 و 9 كخيارات فرعية ضمن المنتج رقم 5 -->
                                        <optgroup label="خيارات لـ {{ $productItem->title_ar }}">
                                            @foreach($productList as $innerProduct)
                                                @if(in_array($innerProduct->id, [8, 9]))
                                                    <option value="{{ $innerProduct->id }}">{{ $innerProduct->title_ar }}</option>
                                                @endif
                                            @endforeach
                                        </optgroup>
                                    @elseif(in_array($productItem->id, [8, 9]))
                                        {{-- تخطي المنتجات 8 و 9 لأنها ضمن خيارات المنتج رقم 5 --}}
                                        @continue
                                    @else
                                        <option value="{{ $productItem->id }}">{{ $productItem->title_ar }}</option>
                                    @endif
                                @endforeach
                            </select>
                            @error('product_id')
                                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                                    <li>{{ $message }}</li>
                                </ul>
                            @enderror
                        </div>
                        
                        <!-- قائمة العلامات التجارية -->
                        <div class="col-12 col-md-6 mb-4">
                            <select required name="brand_id" id="catalouge-download-brand_id" class="form-control form-select">
                                <option selected disabled>-- اختر العلامات التجارية --</option>
                                <!-- قم بإلغاء التعليق وتعديل الحلقة التالية حسب الحاجة لعرض خيارات العلامات التجارية -->
                                {{-- 
                                @foreach($brandList as $brandItem)
                                    <option value="{{ $brandItem->id }}">{{ $brandItem->title_ar }}</option>
                                @endforeach 
                                --}}
                            </select>
                            @error('brand_id')
                                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                                    <li>{{ $message }}</li>
                                </ul>
                            @enderror
                        </div>
                        
                        <!-- حقل الاسم -->
                        <div class="col-12 col-md-6 mb-4">
                            <x-text-input required placeholder="أدخل اسمك" id="name" class="form-control" type="text" name="name" value="{{ old('name') }}"/>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        
                        <!-- حقل البريد الإلكتروني -->
                        <div class="col-12 col-md-6 mb-4">
                            <x-text-input required placeholder="أدخل بريدك الإلكتروني" id="email" class="form-control" type="text" name="email" value="{{ old('email') }}"/>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        
                        <!-- زر التنزيل -->
                        <div class="col-12 text-center">
                            <x-primary-button class="btn btn-primary w-50">
                                <span>تنزيل</span>
                            </x-primary-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        