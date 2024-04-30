<head>
<title>Zafco | Leading manufacturers and distributors of tyres, batteries and lubricants</title>
<meta name="description" content="Explore Zafco, a leading manufacturers and distributors of top-quality tyres, batteries and lubricants. Grow your business with our expertise.">
<meta name="author" content="Zafco">
<meta name="audience" content="all">
<meta name="topic" content="Zafco - tyres, batteries, lubricants manufacturers and distributors ">
<meta name="resourse-type" content="web page">
<meta name="doc-type" content="web page">
<meta name="Language" content="English">
<meta property="article:publisher" content="https://zafco.com/" />
<meta property="og:locale" content="en_US" />
<meta property="og:site_name" content="Zafco" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Zafco | Leading manufacturers and distributors of tyres, batteries and lubricants" />
<meta property="og:description" content="Explore Zafco, a leading manufacturers and distributors of top-quality tyres, batteries and lubricants. Grow your business with our expertise." />
<meta property="og:url" content="https://zafco.com/" />
<meta property="og:image" content="https://zafco.com/images/whitelogo.png" />
<meta name="DC.title" content="Leading manufacturers and distributors of tyres, batteries and lubricants - Zafco">
<meta name="DC.description" content="Explore Zafco, a leading manufacturer and distributor of top-quality tyres, batteries, and lubricants. Grow your business with our expertise.">
<meta name="DC.subject" content="Zafco - leading tyres, batteries, lubricants manufacturers and distributors ">
<meta name="DC.language" scheme="ISO639-1" content="en">
<meta name="google-site-verification" content="HDrI-AdkExoWJazbK-qQLvLXkLpY-UhDqEkwgmltAiU" />
<link rel="canonical" href="https://zafco.com/"/>
</head>

<x-website-layout>
  @include('layouts.header')

             <section class="banner">
        <div class="flexslider">
            <ul class="slides">
            	@foreach ($bannerList as $bannerItem)
			@if ($bannerItem->is_video == 1)
			
			<li>
                    <video autoplay muted loop playsinline id="myVideo" >
                        <source src="{{ $bannerItem->video_url}}" type="video/mp4">
                    </video>
                    <div class="container-fluid position-absolute">
                        <div class="caption col-12 col-md-8">
                            <h1>{{ $bannerItem->title }}</h1>
                             <p>{{ $bannerItem->short_description }}</p>
                            <div class="btns">
                                 <a href="{{ route('contact') }}" class="btn btn-primary"><span>Enquire</span></a>
                                <a href="https://zafco.com/about-us/overview" class="btn btn-outline-primary">
                                <span>Know More</span></a>
                            </div>
                        </div>
                    </div>

                </li>
			
			
			@else

    <li style="background-image: url({{url('/uploads')}}/{{ $bannerItem->banner }});">
                    <div class="container-fluid">
                        <div class="caption col-12 col-md-8">
                            <h1>{{ $bannerItem->title }}</h1>
                            <p>{{ $bannerItem->short_description }}</p>
                            <div class="btns">
                                <a href="{{ route('contact') }}" class="btn btn-primary"><span>Enquire</span></a>
                               
                               @if ($bannerItem->id == 7)
                                <a href="https://zafcowarehousing.com" target="_blank" class="btn btn-outline-primary">
                                <span>Know More</span></a>
                                @elseif ($bannerItem->id == 6)
                                
                                
                                <a href="https://zafco.com/product/details/tyres" class="btn btn-outline-primary">
                                <span>Know More </span></a>
                                
                                
                                @else
                                
                                <a href="https://zafco.com/about-us/overview" class="btn btn-outline-primary">
                                <span>Know More </span></a>
                                
                                @endif
                                
                            </div>
                        </div>
                    </div>
                </li>
			
			
			@endif


            	@endforeach
            </ul>
        </div>
    </section>

    <section class="expertise">
        <div class="container-fluid text-center">
            <h3 class="subtitle wow fadeInDown">
				{{ $productHeadingContent->title }}
			</h3>
            {!! $productHeadingContent->description !!}
        </div>
        <div class="">
            <section class="exp-wrapper">
            
            @isset($productList[0])
            
                <div class="content-hover-show" style="background-image: url({{url('/uploads')}}/{{ $productList[0]->home_background_image }});">
                    <div class="exp-captions">
                    	
                        <h1>{{ $productList[0]->title }}</h1>
                        <p>{!! $productList[0]->short_description !!}</p>
                    </div>
                </div>
                @endisset
                
                 <div class="row d-none d-md-flex">
                
                
                @foreach ($productList as $productItem)
                
                    <aside class="col-12 col-md-4 exp-boxes" data-image="{{url('/uploads')}}/{{ $productItem->home_background_image }}"
                        style="background-image: url({{url('/uploads')}}/{{ $productItem->home_background_image }});">
                        <a href="{{ route('product.details', $productItem->slug) }}"> 
                        <div class="exp-captions">
                            <h1>{{ $productItem->title }}</h1>
                            <p class="font-para">{!! $productItem->short_description !!}</p>
                        </div>
                        
                       <h4>{{ $productItem->title }}</h4>
                       </a>
                    </aside>
                    
                    @endforeach
                </div>
                
                <section class="expertise-carousel d-md-none">
                 @foreach ($productList as $productItem)
               
                    <aside class="col-12 exp-boxes" data-image="{{url('/uploads')}}/{{ $productItem->home_background_image }}"
                        style="background-image: url({{url('/uploads')}}/{{ $productItem->home_background_image }});">
                      
                       <a href="{{ route('product.details', $productItem->slug) }}"> 
                        <div class="exp-captions">
                            <h1>{{ $productItem->title }}</h1>
                            <p class="font-para">{!! $productItem->short_description !!}</p>
                        </div>
                        <h4>Tyre</h4>
                        </a>
                    </aside>
                    @endforeach
                </section>
                
            </section>
        </div>
    </section>

    <section class="our-brands">
        <div class="container-fluid text-center col-md-10">
            <h3 class="subtitle wow fadeInDown">{{ $brandHeadingContent->title }}</h3>
            {!! $brandHeadingContent->description !!}
        </div>
        <div class="container-xl">
            <section class="brand-logos-scroll">
                <div class="brand-logos">
                	@foreach($brandList as $brandItem)
                    <aside class="brand-img">
                        <a href="{{ route('brand.details', $brandItem->slug) }}">
                            <figure><img src="{{url('/uploads')}}/{{ $brandItem->image }}">
                        </figure>
                        </a>
                    </aside>
                    @endforeach
                    
                </div>
                </section>
                <p class="text-center" style="font-size: 12px">*Brand Representation varies by country. Connect with us to know more</p>
            
        </div>
    </section>

    <section class="abt-numbers">
        <div class="container-fluid">
            <div class="row">
                <aside class="col-12 mt-4 mt-lg-0 col-lg-4 abt-num-box">
                    <div class="numb-box wow overHidden" data-wow-duration="1s" data-wow-delay="0.5s">
                        <figure><img src="images/home-page-highlight-1.jpg"></figure>
                        <span class="animation wow numHide" data-wow-duration="1s" data-wow-delay="0.5s"></span>
                        <div class="num-caption">
                            
                            <span class="counter">140 +</span>
                            <h3>Countries</h3>
                        </div>
                    </div>
                </aside>
                <aside class="col-12 mt-4 mt-lg-0 col-lg-4 abt-num-box">
                    <div class="numb-box wow overHidden"  data-wow-duration="1s" data-wow-delay="1s">


  <figure><img src="images/home-page-highlight-2.jpg"></figure>
                      
                      
                        <span class="animation wow numHide" data-wow-duration="1s" data-wow-delay="1s"></span>
                        <div class="num-caption">
                           
                            <span class="counter">400 +</span>
                            
                             <h3>Professionals</h3>
                        </div>
                    </div>
                </aside>
                <aside class="col-12 mt-4 mt-lg-0 col-lg-4 abt-num-box">
                    <div class="numb-box wow overHidden" data-wow-duration="1s" data-wow-delay="1.5s">
                    
  <figure><img src="images/home-page-highlight-3.jpg"></figure>
                   
                        <span class="animation wow numHide" data-wow-duration="1s" data-wow-delay="1.5s"></span>
                        <div class="num-caption">
                            <span class="counter">15 +</span>
                            <h3>Brands</h3>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="stay-tuned">
        <div class="container-fluid">
            <div class="row">
                <aside class="col-12 col-lg-6 tuned-title">
                    <div class="tuned-title-wrap">
                        <h3 class="subtitle wow fadeInDown mb-2">{{ $blogHeadingContent->title }}</h3>
                        	{!! $blogHeadingContent->description !!}
                        <a href="{{ route('blog') }}" class="btn btn-primary wow btnFadeInUp"><span>Explore</span></a>
                    </div>
                </aside>
                <aside class="col-12 col-lg-6 blog-boxes">
                    <div class="blog-carousel blog-home">
                      @foreach($blogList as $blogItem)
                        <aside class="blog-item">
                            <figure><img src="{{url('/uploads')}}/{{ $blogItem->thumbnail_image }}"></figure>
                            <figcaption>
                                <h5>{{ $blogItem->title }}</h5>
                                <p>{!! $blogItem->short_description !!}
                                </p>
                                <a href="{{ route('blog.details', $blogItem->slug) }}" class="btn btn-primary"><span>Read More</span></a>
                            </figcaption>
                        </aside>
                        @endforeach
                    </div>
                    <!-- <div class="progress-scroll" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                        <span class="slider__label sr-only"></span>
                    </div> -->
                </aside>
            </div>
        </div>
    </section>
    <section class="get-in-touch">
    <video autoplay muted loop playsinline class="getin-video">
        <source src="videos/get-in-touch.mp4" type="video/mp4">
    </video>
    <div class="container-fluid position-relative h-100 d-flex justify-content-center align-items-center">
        <div class="text-center">
            <div class="title-wrap">
                <h3 class="subtitle">{{ $contactHeadingContent->title }}</h3>
                <div class="container-fluid position-relative h-100 d-flex justify-content-center align-items-center">
                    {!! $contactHeadingContent->description !!}
                </div>
                <div class="mb-3 justify-content-center">
                    <a href="/support/contact-us" class="btn btn-primary"><span>Contact Us</span></a>
                </div>                
            </div>
        </div>
    </div>
</section>



    <section class="download-cat">
        <div class="container-fluid">
            <div class="title-wrap">
                <h3 class="subtitle wow fadeInDown mb-2">
                {{ $catalogHeadingContent->title }}
                </h3>
                {!! $catalogHeadingContent->description !!}
            </div>
        </div>
         @include('website.catalogue-enquiry')
    </section>
            @include('layouts.footer') 
</x-website-layout>