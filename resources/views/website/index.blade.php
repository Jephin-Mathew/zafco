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

             {{-- <section class="banner">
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
    </section> --}}
    
    {{-- Dynamic buttons --}}
    <section class="banner">
        <div class="flexslider">
            <ul class="slides">
                @foreach ($bannerList as $bannerItem)
                    @php
                        // Get active buttons for this banner using fully qualified namespace
                        $buttonData = \App\Models\BannerButton::where('banner_id', $bannerItem->id)
                                                            ->where('status', 1)
                                                            ->first();
                    @endphp
    
                    @if ($bannerItem->is_video == 1)
                        <li>
                            <video autoplay muted loop playsinline id="myVideo">
                                <source src="{{ $bannerItem->video_url }}" type="video/mp4">
                            </video>
                            <div class="container-fluid position-absolute">
                                <div class="caption col-12 col-md-8">
                                    <h1>{{ $bannerItem->title }}</h1>
                                    <p>{{ $bannerItem->short_description }}</p>
                                    <div class="btns">
                                        @if($buttonData)
                                            {{-- Button 1 --}}
                                            @if(!empty($buttonData->title) && !empty($buttonData->link))
                                                <a href="{{ $buttonData->link }}" class="btn btn-primary">
                                                    <span>{{ $buttonData->title }}</span>
                                                </a>
                                            @endif
    
                                            {{-- Button 2 --}}
                                            @if(!empty($buttonData->title_2) && !empty($buttonData->link_2))
                                                <a href="{{ $buttonData->link_2 }}" class="btn btn-outline-primary">
                                                    <span>{{ $buttonData->title_2 }}</span>
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </li>
                    @else
                        <li style="background-image: url({{ url('/uploads') }}/{{ $bannerItem->banner }});">
                            <div class="container-fluid">
                                <div class="caption col-12 col-md-8">
                                    <h1>{{ $bannerItem->title }}</h1>
                                    <p>{{ $bannerItem->short_description }}</p>
                                    <div class="btns">
                                        @if($buttonData)
                                            {{-- Button 1 --}}
                                            @if(!empty($buttonData->title) && !empty($buttonData->link))
                                                <a href="{{ $buttonData->link }}" class="btn btn-primary">
                                                    <span>{{ $buttonData->title }}</span>
                                                </a>
                                            @endif
    
                                            {{-- Button 2 --}}
                                            @if(!empty($buttonData->title_2) && !empty($buttonData->link_2))
                                                <a href="{{ $buttonData->link_2 }}" class="btn btn-outline-primary">
                                                    <span>{{ $buttonData->title_2 }}</span>
                                                </a>
                                            @endif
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

    {{-- <section class="banner">
        <div class="flexslider">
            <ul class="slides">
                @foreach ($bannerList as $bannerItem)
                    @if ($bannerItem->is_video == 1)
                        <li>
                            <video autoplay muted loop playsinline id="myVideo">
                                <source src="{{ $bannerItem->video_url }}" type="video/mp4">
                            </video>
                            <div class="container-fluid position-absolute">
                                <div class="caption col-12 col-md-8">
                                    <h1>{{ $bannerItem->title }}</h1>
                                    <p>{{ $bannerItem->short_description }}</p>
                                    @if ($bannerItem->priority != 8)
                                        <div class="btns">
                                            <a href="{{ route('contact') }}" class="btn btn-primary"><span>Enquire</span></a>
                                            <a href="https://zafco.com/about-us/overview" class="btn btn-outline-primary">
                                                <span>Know More</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @else
                        <li style="background-image: url({{ url('/uploads') }}/{{ $bannerItem->banner }});">
                            <div class="container-fluid">
                                <div class="caption col-12 col-md-8">
                                    <h1>{{ $bannerItem->title }}</h1>
                                    <p>{{ $bannerItem->short_description }}</p>
                                    @if ($bannerItem->priority != 8)
                                        <div class="btns">
                                            <a href="{{ route('contact') }}" class="btn btn-primary"><span>Enquire</span></a>
                                            @if ($bannerItem->id == 7)
                                                <a href="https://zafcowarehousing.com" target="_blank" class="btn btn-outline-primary">
                                                    <span>Know More</span>
                                                </a>
                                            @elseif ($bannerItem->id == 6)
                                                <a href="https://zafco.com/product/details/tyres" class="btn btn-outline-primary">
                                                    <span>Know More</span>
                                                </a>
                                            @else
                                                <a href="https://zafco.com/about-us/overview" class="btn btn-outline-primary">
                                                    <span>Know More</span>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </section> --}}
    
{{-- ----------------------------------------battery , tyre lub------------------------- --}}
<section class="expertise">
    <div class="container-fluid text-center">
        <h3 class="subtitle wow fadeInDown">
            {{ $productHeadingContent->title }}
        </h3>
        {!! $productHeadingContent->description !!}
    </div>
    
        <section class="exp-wrapper">
            <div class="">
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
{{-- -------------------------------------------------------------------------------- --}}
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

                    {{-- @foreach($brandList as $brandItem)
    @if($brandItem->id != 24) <!-- Skip if ID is 24 -->
        <aside class="brand-img">
            <a href="{{ route('brand.details', $brandItem->slug) }}">
                <figure><img src="{{ url('/uploads') }}/{{ $brandItem->image }}"></figure>
            </a>
        </aside>
    @endif
@endforeach --}}

                    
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

  {{-- Testimonials Section --}}

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const testimonialWrapper = document.querySelector('.swiper-wrapper');
        const testimonialSlides = testimonialWrapper.querySelectorAll('.swiper-slide');
        
        // Check if more than one testimonial exists
        if (testimonialSlides.length > 1) {
            const pagination = document.querySelector('.swiper-pagination');
            const prevButton = document.querySelector('.swiper-button-prev');
            const nextButton = document.querySelector('.swiper-button-next');
            
            // Show navigation and pagination
            pagination.style.display = 'block';
            prevButton.style.display = 'flex';
            nextButton.style.display = 'flex';
            
            // Initialize Swiper with navigation
            new Swiper('.swiper', {
                loop: true,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                slidesPerView: 1,
                spaceBetween: 20,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
            });
        } else {
            // Hide navigation and pagination if only one testimonial
            const pagination = document.querySelector('.swiper-pagination');
            const prevButton = document.querySelector('.swiper-button-prev');
            const nextButton = document.querySelector('.swiper-button-next');
            
            pagination.style.display = 'none';
            prevButton.style.display = 'none';
            nextButton.style.display = 'none';
        }
    });
    </script>
<section class="testimonial">
    <div class="container">
        <h3 class="subtitle text-center wow fadeInDown ">What Our Clients Say</h3>
        <div class="swiper">
            <div class="swiper-wrapper">
                @if ($testimonial->count() > 0)
                    @foreach ($testimonial as $testimonialItem)
                        <div class="swiper-slide">
                            <!-- Testimonial Card -->
                            <div class="testimonial-card">
                                <!-- Image Positioned Inside Parallelogram -->
                                <div class="testimonial-image-wrapper">
                                    <img src="{{ url('/uploads') }}/{{ $testimonialItem->image }}" alt="{{ $testimonialItem->name }}" class="testimonial-image">
                                </div>
                                <!-- Parallelogram Content -->
                                <div class="parallelogram-content">
                                    @if($testimonialItem->logo)
                                        <div class="testimonial-logo">
                                            <img src="{{ url('/uploads') }}/{{ $testimonialItem->logo }}" alt="{{ $testimonialItem->name }} logo" class="testimonial-logo-img">
                                        </div>
                                    @endif
                                    <p class="testimonial-text">{{ $testimonialItem->short_description }}</p>
                                    <h5 class="testimonial-name">{{ $testimonialItem->name }}</h5>
                                    <small class="testimonial-position">{{ $testimonialItem->position }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-center">No testimonials found for this category.</p>
                @endif
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>



 
<style>
.testimonial .subtitle {
    margin-bottom: -180px !important;
}
.testimonial .swiper-pagination {
    margin-top: -180px !important;
    position: relative; /* This can help with precise positioning */
}
.swiper-button-next,
.swiper-button-prev {
    width: 30px; 
    height: 30px; 
    background-color: #0FA1DA;
    border-radius: 50%; 
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2); 
    margin-top: 80px !important
}

.swiper-button-next::after,
.swiper-button-prev::after {
    font-size: 16px; 
    color: #fff;
}

.swiper {
    width: 100%;
    height: auto;
    padding: 20px 0;

}


.swiper-slide {
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Testimonial Card */
.testimonial-card {
    display: flex;
    align-items: center;
    width: 100%;
    max-width: 800px;
    background: #F0F5F8;
    position: relative;
    transform: skewX(-10deg);
    margin: 0 auto;
    padding: 20px 40px;
    
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

/* Image Wrapper */
.testimonial-image-wrapper {
    flex: 0 0 120px; /* Fixed width for the image wrapper */
    height: 120px; /* Fixed height for the image */
    transform: skewX(10deg); /* Counter skew to keep the image straight */
    display: flex;
    justify-content: center;
    align-items: center;
    margin-right: -40px; /* Slight overlap */
    z-index: 1;
    
}

.testimonial-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    margin-left: -200px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

/* Parallelogram Content */
.parallelogram-content {
    flex: 1;
    transform: skewX(10deg); /* Counter skew for the content */
    text-align: left;
    padding-left: 40px;
    z-index: 0; 
}

.testimonial-logo {
    margin-bottom: 20px;
    text-align: left;
}

.testimonial-logo-img {
    max-width: 150px;
    object-fit: contain;
}

.testimonial-text {
    font-size: 16px;
    margin-bottom: 10px;
    color: #6D6D6D;
}

.testimonial-name {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 5px;
    color: #0FA1DA;
}

.testimonial-position {
    font-size: 14px;
    color: #666;
}

/* Responsive styles for tablets (max-width: 992px) */
@media (max-width: 992px) {
    .testimonial {
        position: relative;
        padding-top: 20px; /* Add space for the heading */
    }
    
    .testimonial .subtitle {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 10;
        margin-bottom: 0 !important;
        padding: 10px;
        background-color: transparent;
    }
    .testimonial .swiper-pagination {
        position: relative !important;
        margin-top: 10px !important;
        z-index: 11;
    }
    .testimonial-card {
        max-width: 600px;
        padding: 15px 30px; /* Reduce padding for tablets */
    }

    .testimonial-image-wrapper {
        flex: 0 0 100px; /* Reduce image size */
        height: 100px;
    }

    .testimonial-image {
        margin-left: -150px;
    }

    .parallelogram-content {
        padding-left: 20px; /* Reduce content padding */
    }

    .testimonial-text {
        font-size: 14px; /* Smaller font size for text */
    }

    .testimonial-name {
        font-size: 18px; /* Adjust heading font size */
    }

    .testimonial-position {
        font-size: 12px;
    }

    .swiper {
        padding: 10px 0; /* Reduce padding for swiper */
    }

    .swiper-pagination {
        margin-top: -150px !important; /* Adjust gap */
    }

    .swiper-button-next,
    .swiper-button-prev {
        width: 25px; /* Reduce button size */
        height: 25px;
        margin-top: 50px !important; /* Adjust vertical positioning */
    }

    .swiper-button-next::after,
    .swiper-button-prev::after {
        font-size: 14px; /* Adjust arrow icon size */
    }
}

/* Responsive styles for mobile (max-width: 768px) */
@media (max-width: 768px) {
    
    .testimonial {
        padding-top: 10px;
    }
    .testimonial .subtitle {
        font-size: 18px;
        text-align: center;
    }
    .swiper-pagination {
        margin-top: 20px !important;
        position: relative !important;
        z-index: 11;
    }
    .testimonial-card {
        flex-direction: column; /* Stack content vertically */
        max-width: 500px;
        padding: 10px 20px;
        transform: none; /* Remove skew for simplicity */
    }

    .testimonial-image-wrapper {
        flex: 0 0 120px; /* Larger image size */
        height: 120px;
        margin-bottom: 15px; /* Add spacing between image and content */
        transform: none; /* Remove skew */
    }

    .testimonial-image {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Maintain aspect ratio */
        margin-left: 0px; /* Center the image */
        margin-right: 50px;
        box-shadow: none; /* Optional: Remove shadow for cleaner look */
    }

    .testimonial-logo {
        margin-top: 15px; /* Add space above the logo */
        display: flex;
        justify-content: center; /* Center the logo */
        align-items: center;
    }

    .testimonial-logo-img {
        max-width: 100px; /* Resize the logo for mobile */
        height: auto; /* Maintain logo aspect ratio */
    }

    .parallelogram-content {
        padding-left: 0;
        text-align: center; /* Center-align the text */
        transform: none;
    }

    .testimonial-text {
        font-size: 14px; /* Adjust font size */
        margin-bottom: 8px;
    }

    .testimonial-name {
        font-size: 16px;
    }

    .testimonial-position {
        font-size: 12px;
    }

    .swiper {
        padding: 5px 0; /* Reduce swiper padding */
    }

    .swiper-pagination {
        margin-top: -100px !important; /* Adjust pagination spacing */
    }

    .swiper-button-next,
    .swiper-button-prev {
        width: 18px; /* Smaller buttons */
        height: 18px;
    }

    .swiper-button-next::after,
    .swiper-button-prev::after {
        font-size: 10px; /* Smaller arrow icons */
    }
}

/* Responsive styles for small mobile (max-width: 576px) */
@media (max-width: 576px) {
    .testimonial {
        padding-top: 30px;
    }

    .testimonial .subtitle {
        font-size: 16px;
    }
    .testimonial-card {
        max-width: 100%; /* Full width */
        padding: 10px;
    }

    .testimonial-image-wrapper {
        flex: 0 0 140px; /* Even larger image size for small screens */
        height: 140px;
        margin-bottom: 20px;
    }

    .testimonial-logo {
        margin-top: 10px;
        display: flex;
        justify-content: center;
    }

    .testimonial-logo-img {
        max-width: 120px; /* Slightly larger logo */
        height: auto;
    }

    .parallelogram-content {
        text-align: center; /* Ensure everything is center-aligned */
        padding: 0;
    }

    .testimonial-text {
        font-size: 13px;
    }

    .testimonial-name {
        font-size: 15px;
    }

    .testimonial-position {
        font-size: 11px;
    }
}

</style>

{{-- ------------------------------------------------------------------------------------ --}}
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