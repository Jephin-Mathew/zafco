<x-rs-website-layout>
    @include('layouts.rs.header')
   
   
         <section class="inner-banner-imgonly" style="background-repeat: no-repeat;background-position: center center;background-size: cover;background-image: url({{url('/images')}}/blogsbanner-min.png);">
      </section>
   
   
   <section class="inner-banner banner-no-image">
          <div class="banner-caption">
              <h1><span class="text-gradiant">{{ $content->title_rs }}</span></h1>
              <p>{!! $content->description_rs !!}</p>
          </div>
      </section>
  
       <section class="featured-text no-blue-blur text-center pt-0">
          <div class="container-fluid">
              <div class="row align-items-center">
  
                  <div class="col-12 col-md-12 col-lg-12 featured-content">
                    <!--   <h4 class="text-gradiant text-uppercase"><span class="text-gradiant small-grd">
                              {{ $subcontent->title_rs }}
                              </span></h4> -->
  
                          {!! $subcontent->description_rs !!}
  
  
                  </div>
              </div>
  
          </div>
      </section> 
      <section class="inner-content-area stay-tuned pt-1">
          <div class="container-fluid">
              <aside class="blog-boxes blog-page">
                  <div class="blog-inner">
                      <div class="row">
                      @foreach($blogList as $blogItem)
                          <aside class="col-12 col-lg-3">
                              <div class="blog-item blog-inner-item">
                                  <figure>
                                      <img src="{{url('/uploads')}}/{{ $blogItem->thumbnail_image }}">
                                  </figure>
                                  <figcaption>
                                      <h5>{{ $blogItem->title_rs }}</h5>
                                      <p>{!! $blogItem->short_description_rs !!}
                                      </p>
                                      <a href="{{ route('rs.blog.details', $blogItem->slug) }}" class="btn btn-primary"><span>استكشف</span></a>
                                  </figcaption>
                              </div>
                          </aside>
                          @endforeach
  
  
  
                      </div>
                  </div>
              </aside>
          </div>
      </section>
  
   @include('layouts.rs.footer')
   </x-rs-website-layout>
  