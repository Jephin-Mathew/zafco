<x-ar-website-layout>
  @include('layouts.ar.header')

 <section class="inner-banner banner-no-image">
        <div class="banner-caption">
            <h1>{{$content->title_ar }}</h1>
            {!! $content->description_ar !!}
        </div>
    </section>


    <section class="inner-content-area support-service">
        <div class="container-fluid text-center">
            <div class="title-wrap">
                <h2 class="wow fadeInUp text-black">Warranty Center</h2>
            </div>
        </div>
        <div class="container-sm text-center">
            <div class="form-group">
                 <form method="POST"  action="{{ route('ar.support.getwarrantycard') }}">
					@csrf
            
                 <div class="row">
                       <div class="col-12 col-md-6 mb-4">
                            <select name="country_id" id= "country_id" class="form-control form-select">
                                <option selected disabled>-- Select Country --</option>
                                @foreach($countryList as $countryItem)
                                <option value="{{$countryItem->id}}">{{$countryItem->title_ar}}</option>
                                @endforeach
                                
                            </select>
                        </div>
                        @error('country_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
                        
                        <div class="col-12 col-md-6 mb-4">
                            <select name="product_id" id= "product_id" class="form-control form-select">
                                <option selected disabled>-- Select Products --</option>
                                @foreach($productList as $productItem)
                                <option value="{{$productItem->id}}">{{$productItem->title_ar}}</option>
                                @endforeach
                                
                            </select>
                        </div>
                         @error('product_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror

                        <div class="col-12 col-md-6 mb-4">
                            <select name="brand_id" id= "brand_id" class="form-control form-select">
                                 <option selected disabled>-- Select Brand --</option>
                                @foreach($brandList as $brandItem)
                                 @if(!in_array($brandItem->id, [11, 7, 9, 12]))

                                @continue
                            @endif
                                <option value="{{ $brandItem->id}}">{{ $brandItem->title_ar}}</option>
                                @endforeach
                            </select>
                        </div>
                         @error('brand_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror

                        <div class="col-12 col-md-6 mb-4">
                            <x-text-input placeholder="Enter your email" id="email" class="form-control" type="text" name="email" autofocus value="{{ old('email') }}"/>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-50"><span>Download</span></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>



 @include('layouts.ar.footer')
 </x-ar-website-layout>
