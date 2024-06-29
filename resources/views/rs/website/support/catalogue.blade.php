<x-rs-website-layout>
    @include('layouts.rs.header')
  
        <section class="inner-banner-imgonly" style="background-repeat: no-repeat;background-position: center center;background-size: cover;background-image: url({{url('/images')}}/cataloguesbanner-min.png);">
      </section>
   
   
  <section class="inner-banner banner-no-image">
          <div class="banner-caption">
              <h1>{{ $content->title_rs }}</h1>
              {!! $content->description_rs !!}
          </div>
      </section>
  
      <section class="inner-content-area support-service">
          <div class="container-fluid text-center">
              <div class="title-wrap">
                  <h3 class="subtitle wow fadeInDown">يمكنك تنزيل الكتالوچ من هنا</h3>
                  <h2 class="wow fadeInUp text-black">احصل على كتالوچ المنتج</h2>
              </div>
          </div>
          @include('rs.website.catalogue-enquiry')
      </section>
  
  
   @include('layouts.rs.footer')
   </x-rs-website-layout>