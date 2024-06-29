<x-rs-website-layout>
    @include('layouts.rs.header')
   
   <section class="inner-banner banner-no-image" style="background-repeat: no-repeat;background-position: center center;background-size: cover;background-image: url({{url('/uploads')}}/{{ $blogDetails->banner }});">
          <div class="banner-caption">
              <h1 class="text-gradiant">
              {{$blogDetails->title_rs}}
      
          </div>
      </section>
  
  
      <section class="blog-page inner-content-area pb-5">
          <div class="container-fluid">
              <div class="blog-content">
                  {!! $blogDetails->description_rs !!}
              </div>
  
          </div>
      </section>
  
       @isset($relatedBlogList)
      <section class="stay-tuned inner-content-area pt-0">
          <div class="container-fluid">
              <hr class="pb-5">
              <h2 class="text-center">Related Blogs</h2>
              <aside class="blog-boxes pt-5 pb-0">
                  <div class="blog-carousel-inner">
                   @foreach($relatedBlogList as $blogItem)
                      <aside class="blog-item">
                          <figure><img src="{{url('/uploads')}}/{{ $blogItem->thumbnail_image }}"></figure>
                          <figcaption>
                              <h5>{!! $blogItem->title_rs !!}</h5>
                              <p>{!! $blogItem->short_description_rs !!}
                              </p>
                              <a href="{{ route('rs.blog.details', $blogItem->slug) }}" class="btn btn-primary"><span>Read More</span></a>
                          </figcaption>
                      </aside>
                      @endforeach
                        
              </aside>
          </div>
          </div>
      </section>
  @endisset
  
   @include('layouts.rs.footer')
  </x-rs-website-layout>