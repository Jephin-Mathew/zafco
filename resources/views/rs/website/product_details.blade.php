<x-rs-website-layout>
    @include('layouts.rs.header')
    
      <section class="inner-banner d-flex flex-column" style="background-image: url({{url('/uploads')}}/{{ $productDetails->banner }});">
            {!! $productDetails->banner_title_rs !!} 
      </section>
  
      <section class="featured-text">
          <div class="container-fluid ps-md-0">
              <div class="row align-items-center">
                  <div class="col-12 col-md-5 col-lg-5 featured-img">
                      <img src="{{url('/uploads')}}/{{ $productDetails->image }}">
                  </div>
                  <div class="col-12 col-md-7 col-lg-7 featured-content">
                      {!! $productDetails->description_rs !!}
  
                  </div>
              </div>
          </div>
      </section>
  
      <section class=" our-brands inner-brands" style="background-repeat: no-repeat;background-position: center center;background-size: cover;-webkit-background-size: cover;-moz-background-size: cover;-o-background-size: cover; background-image: url({{url('/uploads')}}/{{ $productDetails->background_image }});">
          <div class="container-fluid">
              
              @if (count($ourBrandList) > 0)
              {!! $productDetails->our_brand_description_rs !!}
              <section class="pro-brand-logos brand-logos-scroll no-border" dir="ltr">
                  <div class="brand-logos">
                      @foreach($ourBrandList as $ourBrandItem)
                      <aside class="brand-img">
                          <a href="{{ route('rs.brand.details', $ourBrandItem->slug) }}">
                          <figure><img src="{{url('/uploads')}}/{{ $ourBrandItem->image }}"></figure>
                          </a>
                      </aside>
                      @endforeach
                  </div>
              </section>
              @endif
              
              @if (count($partnerBrandList) > 0)
             {!! $productDetails->partner_brand_description_rs !!}
             
              <section class="brand-logos-scroll-2" dir="ltr">
                  <div class="brand-logos">
                  @foreach($partnerBrandList as $partnerBrandItem)
                      <aside class="brand-img">
                       <a href="{{ route('rs.brand.details', $partnerBrandItem->slug) }}">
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
                  <h3 class="subtitle">يمكنك تنزيل الكتالوچ من هنا</h3>
                  <h2><span class="text-gradiant">ابحث عن منتجاتك</span></h2>
              </div>
          </div>
          @include('rs.website.catalogue-enquiry')
      </section>
       @include('layouts.rs.footer')
      
  </x-rs-website-layout>
  