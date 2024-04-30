
@if ($productDetails->slug === 'tyres')
        @include('meta.tyres_meta')
    @elseif ($productDetails->slug === 'batteries')
        @include('meta.batteries_meta')
    @elseif ($productDetails->slug === 'lubricants')
        @include('meta.lubricants_meta')
    @endif

    
<x-website-layout>
@include('layouts.header')



  
    <section class="inner-banner d-flex flex-column" style="background-image: url({{url("/uploads")}}/{{ $productDetails->banner }});">
          {!! $productDetails->banner_title !!} 
    </section>

    <section class="featured-text">
        <div class="container-fluid ps-md-0">
            <div class="row align-items-center">
                <div class="col-12 col-md-5 col-lg-5 featured-img">
                    <img src="{{url("/uploads")}}/{{ $productDetails->image }}">
                </div>
                <div class="col-12 col-md-7 col-lg-7 featured-content">
					{!! $productDetails->description !!}

                </div>
            </div>
        </div>
    </section>

    <section class=" our-brands inner-brands" style="background-repeat: no-repeat;background-position: center center;background-size: cover;-webkit-background-size: cover;-moz-background-size: cover;-o-background-size: cover; background-image: url({{url('/uploads')}}/{{ $productDetails->background_image }});">
        <div class="container-fluid">
        	
        	@if (count($ourBrandList) > 0)
            {!! $productDetails->our_brand_description !!}
            <section class="pro-brand-logos brand-logos-scroll no-border">
                <div class="brand-logos">
                	@foreach($ourBrandList as $ourBrandItem)
                    <aside class="brand-img">
                    	<a href="{{ route('brand.details', $ourBrandItem->slug) }}">
                        <figure><img src="{{url('/uploads')}}/{{ $ourBrandItem->image }}"></figure>
                        </a>
                    </aside>
                    @endforeach
                </div>
            </section>
			@endif
			
			@if (count($partnerBrandList) > 0)
           {!! $productDetails->partner_brand_description !!}
           
            <section class="brand-logos-scroll-2">
                <div class="brand-logos">
                @foreach($partnerBrandList as $partnerBrandItem)
                    <aside class="brand-img">
                     <a href="{{ route('brand.details', $partnerBrandItem->slug) }}">
                        <figure><img src="{{url('/uploads')}}/{{ $partnerBrandItem->image }}"></figure>
                        </a>
                    </aside>
                    @endforeach
                </div>
            </section>
            @endif
			
        </div>
    </section>

    <section class="download-cat">
        <div class="container-fluid">
            <div class="title-wrap">
                <h3 class="subtitle">You can download Catalogue from here</h3>
                <h2>find your <span class="text-gradiant">products</span></h2>
            </div>
        </div>
        @include('website.catalogue-enquiry')
    </section>
     @include('layouts.footer')
    
</x-website-layout>


