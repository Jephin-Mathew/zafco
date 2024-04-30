<x-website-layout>
  @include('layouts.ar.header')
 
 <section class="inner-banner banner-no-image">
        <div class="banner-caption">
            <h1><span class="text-gradiant">{{ $content->title_ar }}</span></h1>
            <p>{!! $content->description_ar !!}</p>
        </div>
    </section>

   <!--  <section class="featured-text no-blue-blur text-center py-5">
        <div class="container-fluid">
            <div class="row align-items-center">

                <div class="col-12 col-md-12 col-lg-12 featured-content">
                    <h4 class="text-gradiant text-uppercase"><span class="text-gradiant small-grd">You can download
                            Catalog from
                            here</span></h4>
                    <h2>Get Technical information </h2>


                </div>
            </div>

        </div>
    </section> -->
    <section class="inner-content-area stay-tuned pt-1">
        <div class="container-fluid">
            <aside class="blog-boxes blog-page">
                <div class="blog-inner">
                    <div class="row">
                    @foreach($newsList as $newsItem)
                        <aside class="col-12 col-lg-3">
                            <div class="blog-item blog-inner-item">
                                <figure>
                                	<img src="{{url('/uploads')}}/{{ $newsItem->thumbnail_image }}">
                                </figure>
                                <figcaption>
                                    <h5>{{ $newsItem->title_ar }}</h5>
                                    <p>{!! $newsItem->short_description_ar !!}
                                    </p>
                                    <a href="{{ route('ar.news.details', $newsItem->slug) }}" class="btn btn-primary"><span>Read More</span></a>
                                </figcaption>
                            </div>
                        </aside>
                        @endforeach



                    </div>
                </div>
            </aside>
        </div>
    </section>

 @include('layouts.ar.footer')
 </x-website-layout>
