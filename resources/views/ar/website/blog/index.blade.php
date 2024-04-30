<head>
<title>Blogs - Leading manufacturers and distributors of tyres, batteries and lubricants | Zafco</title>
<meta name="description" content="Check out Zafco's informative blogs on tyre, battery, and lubricant manufacturing and distribution. Stay informed, stay ahead. Visit now">
<meta name="author" content="Zafco">
<meta name="audience" content="all">
<meta name="topic" content="Blogs - tyres, batteries, lubricants manufacturers and distributors">
<meta name="resourse-type" content="web page">
<meta name="doc-type" content="web page">
<meta name="Language" content="Arabic">
<meta property="article:publisher" content="https://zafco.com/ar/blog" />
<meta property="og:locale" content="ar_AR" />
<meta property="og:site_name" content="Zafco" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Blogs - Leading manufacturers and distributors of tyres, batteries and lubricants | Zafco" />
<meta property="og:description" content="Experience life at Zafco, a leading manufacturer and distributor of tyres, batteries, and lubricants. Visit Zafco to learn about our culture and products." />
<meta property="og:url" content="https://zafco.com/ar/blog" />
<meta property="og:image" content="https://zafco.com/images/whitelogo.png" />
<meta name="DC.title" content="Life At Zafco - Manufacturers and distributors of tyres, batteries and lubricants | Zafco ">
<meta name="DC.description" content="Check out Zafco's informative blogs on tyre, battery, and lubricant manufacturing and distribution. Stay informed, stay ahead. Visit now">
<meta name="DC.subject" content="Life at Zafco - leading tyres, batteries, lubricants manufacturers and distributors">
<meta name="DC.language" scheme="ISO639-1" content="ar">
       <link rel="canonical" href="https://zafco.com/ar/blog"/>
</head>

<x-ar-website-layout>
  @include('layouts.ar.header')
 
 
       <section class="inner-banner-imgonly" style="background-repeat: no-repeat;background-position: center center;background-size: cover;background-image: url({{url('/images')}}/blogsbanner-min.png);">
    </section>
 
 
 <section class="inner-banner banner-no-image">
        <div class="banner-caption">
            <h1><span class="text-gradiant">{{ $content->title_ar }}</span></h1>
            <p>{!! $content->description_ar !!}</p>
        </div>
    </section>

     <section class="featured-text no-blue-blur text-center pt-0">
        <div class="container-fluid">
            <div class="row align-items-center">

                <div class="col-12 col-md-12 col-lg-12 featured-content">
                  <!--   <h4 class="text-gradiant text-uppercase"><span class="text-gradiant small-grd">
                    		{{ $subcontent->title_ar }}
                    		</span></h4> -->

						{!! $subcontent->description_ar !!}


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
                                    <h5>{{ $blogItem->title_ar }}</h5>
                                    <p>{!! $blogItem->short_description_ar !!}
                                    </p>
                                    <a href="{{ route('ar.blog.details', $blogItem->slug) }}" class="btn btn-primary"><span>استكشف</span></a>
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
 </x-ar-website-layout>
