<head>
<title>Life At Zafco - Manufacturers and distributors of tyres, batteries and lubricants | Zafco </title>
<meta name="description" content="Experience life at Zafco, a leading manufacturers and distributors of tyres, batteries and lubricants. Visit Zafco to learn about our culture and products.">
<meta name="author" content="Zafco">
<meta name="audience" content="all">
<meta name="topic" content="Life at Zafco - tyres, batteries, lubricants manufacturers and distributors">
<meta name="resourse-type" content="web page">
<meta name="doc-type" content="web page">
<meta name="Language" content="English">
<meta property="article:publisher" content="https://zafco.com/about-us/life-at-zafco" />
<meta property="og:locale" content="en_US" />
<meta property="og:site_name" content="Zafco" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Life At Zafco - Manufacturers and distributors of tyres, batteries and lubricants | Zafco" />
<meta property="og:description" content="Experience life at Zafco, a leading manufacturer and distributor of tyres, batteries and lubricants. Visit Zafco to learn about our culture and products." />
<meta property="og:url" content="https://zafco.com/about-us/life-at-zafco" />
<meta property="og:image" content="https://zafco.com/images/whitelogo.png" />
<meta name="DC.title" content="Life At Zafco - Manufacturers and distributors of tyres, batteries and lubricants | Zafco ">
<meta name="DC.description" content="Experience life at Zafco, a leading manufacturer and distributor of tyres, batteries and lubricants. Visit Zafco to learn about our culture and products.">
<meta name="DC.subject" content="Life at Zafco - leading tyres, batteries, lubricants manufacturers and distributors">
<meta name="DC.language" scheme="ISO639-1" content="en">
<link rel="canonical" href="https://zafco.com/about-us/life-at-zafco"/>
</head>

<x-website-layout>
  @include('layouts.header')
  
       <section class="inner-banner-imgonly" style="background-repeat: no-repeat;background-position: center center;background-size: cover;background-image: url({{url('/images')}}/life.jpg);">
    </section>
 
 
    <section class="inner-banner banner-no-image">
        <div class="banner-caption">
            <h1 class="wow fadeInDown">{{ $titleContent->title }}</h1>
            <h1 class="text-gradiant">Life at Zafco</h1>
        </div>
    </section>

    <section class="featured-text no-blue-blur text-center p-0">
        <div class="container-fluid">
            <div class="row justify-content-md-center">

                <div class="col-12 col-md-9 col-lg-9 featured-content">
                    {!! $titleContent->description !!}
                </div>
            </div>

        </div>
    </section>
    <section class="peopleandcareer career-boxes">
        <div class="container-fluid">
            <div class="row align-items-end">
                <aside class="col-12 col-md-6 col-lg-4 f-box f-box-1">
                    <figure><img src="/images/cari-1.jpg"></figure>
                    <div class="cari-boxes-wrap">
                        <div class="blue-text-box">
                            <span class="fs-3">400+</span>
                            <h5>Professionals</h5>
                        </div>
                        <div class="blue-text-box">
                            <span class="fs-3">140+</span>
                            <h5>Countries</h5>
                        </div>
                    </div>
                </aside>
                <aside class="col-12 col-md-6 col-lg-4 f-box f-box-2">
                    <figure><img src="/images/cari-2.jpg"></figure>
                    <figure ><img src="/images/cari-4.jpg"></figure>
                    <!-- <div class="cari-boxes-wrap half">
                        <figure class="mb-0"><img src="/images/cari-5.jpg"></figure>
                        <div class="colms">
                            <div class="blue-text-box">
                                <span class="fs-3">15+</span>
                                <h5>Brands</h5>
                            </div>
                            <div class="blue-text-box">
                                <span class="fs-3">9</span>
                                <h5>Warehouses & Factories
</h5>
                            </div>
                        </div>
                    </div> -->
                </aside>
                <aside class="col-12 col-md-12 col-lg-4 f-box f-box-3">
                    <div class="cari-boxes-wrap half">
<div class="blue-text-box m-0">
                            <span class="fs-3">15+</span>
                            <h5> Brands</h5>
                        </div>
                        <div class="blue-text-box">
                            <span class="fs-3">8</span>
                            <h5> Offices Worldwide</h5>
                        </div>
                    </div>
                    <!-- <figure><img src="/images/cari-4.jpg"></figure> -->
                                            <figure class="mb-0"><img src="/images/group-photo.png"></figure>
                    
                </aside>
            </div>
        </div>
        <div class="container work-freedom">
            <div class="row">
                <div class="col-12 col-sm text-center freedom-box">
                    <h4 class="text-blue m-0">{{ $highlightWorkFreedomContent->title }}</h4>
                    <p class="text-black">
                    {!! $highlightWorkFreedomContent->description !!}
                    </p>
                </div>
                <div class="col-12 col-sm text-center freedom-box">
                    <h4 class="text-blue m-0">{!! $highlightPaidHighlightContent->title !!}</h4>
                    <p class="text-black">{!! $highlightPaidHighlightContent->description !!}</p>
                </div>
                <div class="col-12 col-sm text-center freedom-box">
                    <h4 class="text-blue m-0">{!! $highlightChallenginContent->title !!}</h4>
                    <p class="text-black">
                    {!! $highlightChallenginContent->description !!}
                    </p>
                </div>
            </div>
            
        </div>

    </section>

@if (count($jobOpenings) > 0)
    <section class="currentOpenings">
        <div class="container-sm">
            <div class="title-wrap">
                <h3>Our Current Openings </h3>
            </div>
            <div class="accordion accordion-flush" id="accordionFlushExample">
            	@foreach($jobOpenings as $item)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#flush-collapse{{ $item->id }}" aria-expanded="false" aria-controls="flush-collapse{{$item->id}}">
                            <span class="h5 text-uppercase">{{ $item->title }}</span>
                            {!! $item->sub_title !!}
                        </button>
                    </h2>
                    <div id="flush-collapse{{$item->id}}" class="accordion-collapse collapse" aria-labelledby="flush-heading{{$item->id}}"
                        data-bs-parent="#flush-heading{{$item->id}}">
                        <div class="accordion-body">
                           {!! $item->short_description !!}
                           
                           <br><br>
                           <a href="{{ route('job-opening.details', $item->slug) }}" class="btn btn-primary">
                           	<span>Read More</span>
                           </a>
                        </div>
                    </div>
                </div>
				@endforeach
                 
            </div>
        </div>
    </section>
    @endif
 @include('layouts.footer')
 </x-website-layout>
