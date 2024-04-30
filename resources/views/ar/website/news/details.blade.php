<x-ar-website-layout>
  @include('layouts.ar.header')
 
 <section class="inner-banner banner-no-image" style="background-image: url({{url('/uploads')}}/{{ $newsDetails->banner }});">
        <div class="banner-caption">
            <h1 class="text-white">
			{{$newsDetails->title_ar }}
	<span class="text-gradiant">Blog</span></h1>
        </div>
    </section>


    <section class="blog-page inner-content-area pb-5">
        <div class="container-fluid">
            <div class="blog-content">
				{!! $newsDetails->description_ar !!}
            </div>

        </div>
    </section>

	 @isset($relatedNewsList)
    <section class="stay-tuned inner-content-area pt-0">
        <div class="container-fluid">
            <hr class="pb-5">
            <h2 class="text-center">Related News</h2>
            <aside class="blog-boxes pt-5 pb-0">
                <div class="blog-carousel-inner">
                 @foreach($relatedNewsList as $newsItem)
                    <aside class="blog-item">
                        <figure><img src="{{url('/uploads')}}/{{ $newsItem->thumbnail_image }}"></figure>
                        <figcaption>
                            <h5>{!! $newsItem->title !!}</h5>
                            <p>{!! $newsItem->short_description_ar !!}
                            </p>
                            <a href="{{ route('ar.blog.details', $newsItem->slug) }}" class="btn btn-primary"><span>Read More</span></a>
                        </figcaption>
                    </aside>
                    @endforeach
                      
            </aside>
        </div>
    </section>
@endisset

 @include('layouts.ar.footer')
 </x-ar-website-layout>
