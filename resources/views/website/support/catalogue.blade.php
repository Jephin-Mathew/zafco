<head>
<title>Catalogues - Tyres, batteries, lubricants manufacturers and distributors | Zafco</title>
<meta name="description" content="Check out our extensive catalogue of top-quality tyres, batteries, and lubricants. Zafco is one of the leading manufacturers and distributors in the industry.">
<meta name="author" content="Zafco">
<meta name="audience" content="all">
<meta name="topic" content="Catalogues - tyres, batteries, lubricants manufacturers and distributors | Zafco">
<meta name="resourse-type" content="web page">
<meta name="doc-type" content="web page">
<meta name="Language" content="English">
<meta property="article:publisher" content="https://zafco.com/support/catalogue" />
<meta property="og:locale" content="en_US" />
<meta property="og:site_name" content="Zafco" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Catalogues - Tyres, batteries, lubricants manufacturers and distributors | Zafco" />
<meta property="og:description" content="Check out our extensive Catalogue of top-quality tyres, batteries, and lubricants. Zafco is one of the leading manufacturers and distributors in the industry." />
<meta property="og:url" content="https://zafco.com/support/catalogue" />
<meta property="og:image" content="https://zafco.com/images/whitelogo.png" />
<meta name="DC.title" content="Catalogues - Tyres, batteries, lubricants manufacturers and distributors | Zafco">
<meta name="DC.description" content="Check out our extensive Catalogue of top-quality tyres, batteries, and lubricants. Zafco is one of the leading manufacturers and distributors in the industry.">
<meta name="DC.subject" content="Catalogues - tyres, batteries, lubricants manufacturers and distributors | Zafco">
<meta name="DC.language" scheme="ISO639-1" content="en">
<link rel="canonical" href="https://zafco.com/support/catalogue"/>
</head>
<x-website-layout>
  @include('layouts.header')

      <section class="inner-banner-imgonly" style="background-repeat: no-repeat;background-position: center center;background-size: cover;background-image: url({{url('/images')}}/cataloguesbanner-min.png);">
    </section>
 
 
<section class="inner-banner banner-no-image">
        <div class="banner-caption">
			<h1>{{ $content->title }}</h1>
			{!! $content->description !!}
        </div>
    </section>

    <section class="inner-content-area support-service">
        <div class="container-fluid text-center">
            <div class="title-wrap">
                <h3 class="subtitle wow fadeInDown">You can download Catalogue from here</h3>
                <h4 class="wow fadeInUp text-black">Get Product Catalogue</h4>
            </div>
        </div>
        @include('website.catalogue-enquiry')
    </section>


 @include('layouts.footer')
 </x-website-layout>
