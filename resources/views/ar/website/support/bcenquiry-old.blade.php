
<head>
<title>Contact us - Leading manufacturers and distributors of tyres, batteries and lubricants | Zafco </title>
<meta name="description" content="Get in touch with Zafco, a leading manufacturers and distributors of tyres, batteries and lubricants. Quality products, expert service. Contact us now.">
<meta name="author" content="Zafco">
<meta name="audience" content="all">
<meta name="topic" content="Contact us - Leading manufacturers and distributors of tyres batteries and lubricants | Zafco ">
<meta name="resourse-type" content="web page">
<meta name="doc-type" content="web page">
<meta name="Language" content="Arabic">
<meta property="article:publisher" content=" https://zafco.com/support/contact-us" />
<meta property="og:locale" content="ar_AR" />
<meta property="og:site_name" content="Zafco" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Contact us - Leading manufacturers and distributors of tyres, batteries and lubricants | Zafco" />
<meta property="og:description" content="Get in touch with Zafco, a leading manufacturers and distributors of tyres, batteries and lubricants. Quality products, expert service. Contact us now." />
<meta property="og:url" content=" https://zafco.com/support/contact-us" />
<meta property="og:image" content="https://zafco.com/images/whitelogo.png" />
<meta name="DC.title" content="Contact us - Leading manufacturers and distributors of tyres, batteries and lubricants | Zafco">
<meta name="DC.description" content="Get in touch with Zafco, a leading manufacturers and distributors of tyres, batteries and lubricants. Quality products, expert service. Contact us now.">
<meta name="DC.subject" content="Contact us - Leading manufacturers and distributors of tyres, batteries and lubricants | Zafco">
<meta name="DC.language" scheme="ISO639-1" content="ar">
<link rel="canonical" href="https://zafco.com/ar/support/contact-us"/>
</head>
<x-ar-website-layout>
    @include('layouts.ar.header')


  <header>
        <div class="container-fluid">
            <div class="row align-items-center position-relative">
                <aside class="col-7 col-md-3 col-lg-3 logo">
                    <a href="/ar">
                    <img src="/images/logo1.png" >
                    </a>
                </aside>
                <aside class="col-5 col-md-9 col-lg-9 main-menu">
                    <nav class="navbar navbar-expand-md">
                        <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="line"></span>
                            <span class="line"></span>
                            <span class="line"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <div class="menu-wrap">
                                <ul class="navbar-nav">
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="/" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false" style="color:black;">منتجات</a>
                                         <ul class="dropdown-menu">
                                        	@foreach($productList as $productItem)
                                        	<?php $brandList = DB::select("select b.* from brands as b where b.id in (select brand_id from product_our_brands where product_id = ".$productItem->id.") || b.id in (select brand_id from product_partner_brands where product_id = ".$productItem->id.") order by b.priority;");
                                        	?>
                                        	 
        		<?php if(empty($brandList)){?>
                    <li>
                                            	<a class="dropdown-item" href="{{ route('product.details', $productItem->slug) }}">
                                            	{{ $productItem->title_ar }}
                                            	</a>
                                            </li>
                                            
				<?php }else {?>
                                            
                                            
                    <li class="dropdown sub-dropdown">
                                            	<a class="dropdown-item dropdown-toggle"
                                                    href="{{ route('ar.product.details', $productItem->slug) }}">
                                                    	{{ $productItem->title_ar }}</a>
                                                <ul class=" dropdown-menu " role="menu">
                                                @foreach($brandList as $brandItem)
                                                    <li><a href="{{ route('ar.brand.details', $brandItem->slug) }}" class="text-black dropdown-item">
                                                    
                                                    {{ $brandItem->title_ar }}
                                                    
                                                    </a></li>
                                                          
                                                        @endforeach
                                                        
                                                </ul>
                                            </li>
                                            
                                                 
				<?php } ?>
                                            
					
											@endforeach
                                        </ul>
                                    </li>
                                  
                                    <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="/ar" role="button"
                                            data-bs-toggle="dropdown" aria-expanded="false" style="color:black;">من نحن</a>
                                        <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('ar.about-us.overview') }}" style="color:black;">نظرة عامة</a></li>
                                            <li><a class="dropdown-item" href="{{ route('ar.about-us.vision-mission') }}" style="color:black;">الرؤية والرسالة</a>
                                            </li>
                                            <li><a class="dropdown-item" href="{{ route('ar.about-us.life-at-zafco') }}" style="color:black;">الحياة في زافكو</a></li>
                                        </ul>
                                    </li>
                                      <li class="nav-item">
                                      <a class="nav-link" href="{{ route('ar.blog') }}" style="color:black;">مدونات</a>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="/" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false" style="color:black;">اتصل بنا </a>
                                        <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('ar.support.catalogue') }}" style="color:black;">كتالوچات</a></li>
                                           <!--  <li><a class="dropdown-item" href="{{ route('ar.support.technicalinfo') }}">Technical info</a></li> -->
                                            <!-- <li><a class="dropdown-item" href="{{ route('ar.support.warranty-center') }}">Warranty Center</a></li> -->
                                            <!-- <li><a class="dropdown-item" href="{{ route('ar.news') }}">Media Center</a></li> -->
                                            <li><a class="dropdown-item" href="{{ route('ar.support.contact') }}" style="color:black;">اتصل</a></li>
                                           <!--  <li><a class="dropdown-item" href="{{ route('ar.support.b2c-enquiry') }}">B2C</a></li> -->
                                        </ul>
                                    </li>
                                </ul>
                                 <div class="language">
                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <span> 
       English</span>
                                        </button>
                                        <ul class="dropdown-menu">
                                    
                                        <li><a class="dropdown-item active" href="{{ route('change-language', 'ar') }}"><span>    
                                                                                  
                                            
                                        Arabic</span></a></li>
                                            <li><a class="dropdown-item" href="{{ route('change-language', 'en') }}"><span>English</span></a></li>
                                        </ul>
                                    </div>
                                </div>  
                            </div>
                        </div>
                    </nav>

                </aside>

            </div>
        </div>
    </header>
   
 <section class="get-in-touch contact-inner">

        <div class="container-fluid position-relative  h-100">
            <!-- <div class="row align-content-center h-100">
                <aside class="col-12 col-md-12 col-lg-7">
                    <div class="title-wrap align-self-center">
                        <h3 class="subtitle">{{ $content->title_ar }}</h3>
                        <h2>{!! $content->description_ar !!}</h2>
                    </div>
                    <div class="ft-box row align-items-end">
                        <aside class="col-12 col-md-12 col-lg-6">
                            <address class="mt-4">
                                <h5>العنوان</h5>
                                <p> <strong>مجموعة زافكو القابضة المحدودة، منطقة جبل علي الحرة (جنوب) - دبي - الإمارات العربية المتحدة
                                </strong></p>
                            </address>
                            <address class="mt-4 mb-0">
                                <h5 class="mt-2">اتصل بنا</h5>
                                <p class="mb-3">
                                <a href="tel:+971506454098" class="text-info">971506454098+</a>
                                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" class="me-3">
                                        <path
                                            d="M15.0504 5C16.0272 5.19057 16.9248 5.66826 17.6285 6.37194C18.3322 7.07561 18.8099 7.97326 19.0004 8.95M15.0504 1C17.0797 1.22544 18.972 2.13417 20.4167 3.57701C21.8613 5.01984 22.7724 6.91101 23.0004 8.94M22.0004 16.92V19.92C22.0016 20.1985 21.9445 20.4742 21.8329 20.7293C21.7214 20.9845 21.5577 21.2136 21.3525 21.4019C21.1473 21.5901 20.905 21.7335 20.6412 21.8227C20.3773 21.9119 20.0978 21.9451 19.8204 21.92C16.7433 21.5856 13.7874 20.5341 11.1904 18.85C8.77425 17.3147 6.72576 15.2662 5.19042 12.85C3.5004 10.2412 2.44866 7.27099 2.12042 4.18C2.09543 3.90347 2.1283 3.62476 2.21692 3.36162C2.30555 3.09849 2.44799 2.85669 2.63519 2.65162C2.82238 2.44655 3.05023 2.28271 3.30421 2.17052C3.5582 2.05833 3.83276 2.00026 4.11042 2H7.11042C7.59573 1.99522 8.06621 2.16708 8.43418 2.48353C8.80215 2.79999 9.0425 3.23945 9.11042 3.72C9.23704 4.68007 9.47187 5.62273 9.81042 6.53C9.94497 6.88792 9.97408 7.27691 9.89433 7.65088C9.81457 8.02485 9.62928 8.36811 9.36042 8.64L8.09042 9.91C9.51398 12.4135 11.5869 14.4864 14.0904 15.91L15.3604 14.64C15.6323 14.3711 15.9756 14.1858 16.3495 14.1061C16.7235 14.0263 17.1125 14.0555 17.4704 14.19C18.3777 14.5286 19.3204 14.7634 20.2804 14.89C20.7662 14.9585 21.2098 15.2032 21.527 15.5775C21.8441 15.9518 22.0126 16.4296 22.0004 16.92Z"
                                            stroke="#0F5F93" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg> 
                                     
                                </p>
                                
                                <p class="mb-3">
                                <a href="tel:+97148073518" class="text-info">97148073518+</a>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" class="me-3">
                                        <path
                                            d="M15.0504 5C16.0272 5.19057 16.9248 5.66826 17.6285 6.37194C18.3322 7.07561 18.8099 7.97326 19.0004 8.95M15.0504 1C17.0797 1.22544 18.972 2.13417 20.4167 3.57701C21.8613 5.01984 22.7724 6.91101 23.0004 8.94M22.0004 16.92V19.92C22.0016 20.1985 21.9445 20.4742 21.8329 20.7293C21.7214 20.9845 21.5577 21.2136 21.3525 21.4019C21.1473 21.5901 20.905 21.7335 20.6412 21.8227C20.3773 21.9119 20.0978 21.9451 19.8204 21.92C16.7433 21.5856 13.7874 20.5341 11.1904 18.85C8.77425 17.3147 6.72576 15.2662 5.19042 12.85C3.5004 10.2412 2.44866 7.27099 2.12042 4.18C2.09543 3.90347 2.1283 3.62476 2.21692 3.36162C2.30555 3.09849 2.44799 2.85669 2.63519 2.65162C2.82238 2.44655 3.05023 2.28271 3.30421 2.17052C3.5582 2.05833 3.83276 2.00026 4.11042 2H7.11042C7.59573 1.99522 8.06621 2.16708 8.43418 2.48353C8.80215 2.79999 9.0425 3.23945 9.11042 3.72C9.23704 4.68007 9.47187 5.62273 9.81042 6.53C9.94497 6.88792 9.97408 7.27691 9.89433 7.65088C9.81457 8.02485 9.62928 8.36811 9.36042 8.64L8.09042 9.91C9.51398 12.4135 11.5869 14.4864 14.0904 15.91L15.3604 14.64C15.6323 14.3711 15.9756 14.1858 16.3495 14.1061C16.7235 14.0263 17.1125 14.0555 17.4704 14.19C18.3777 14.5286 19.3204 14.7634 20.2804 14.89C20.7662 14.9585 21.2098 15.2032 21.527 15.5775C21.8441 15.9518 22.0126 16.4296 22.0004 16.92Z"
                                            stroke="#0F5F93" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>  
                                </p>
                                <p class="mb-3">
                                <a href="tel:+971506454098" class="text-info">971506454098+</a>
                                   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" class="me-3">
                                        <path
                                            d="M15.0504 5C16.0272 5.19057 16.9248 5.66826 17.6285 6.37194C18.3322 7.07561 18.8099 7.97326 19.0004 8.95M15.0504 1C17.0797 1.22544 18.972 2.13417 20.4167 3.57701C21.8613 5.01984 22.7724 6.91101 23.0004 8.94M22.0004 16.92V19.92C22.0016 20.1985 21.9445 20.4742 21.8329 20.7293C21.7214 20.9845 21.5577 21.2136 21.3525 21.4019C21.1473 21.5901 20.905 21.7335 20.6412 21.8227C20.3773 21.9119 20.0978 21.9451 19.8204 21.92C16.7433 21.5856 13.7874 20.5341 11.1904 18.85C8.77425 17.3147 6.72576 15.2662 5.19042 12.85C3.5004 10.2412 2.44866 7.27099 2.12042 4.18C2.09543 3.90347 2.1283 3.62476 2.21692 3.36162C2.30555 3.09849 2.44799 2.85669 2.63519 2.65162C2.82238 2.44655 3.05023 2.28271 3.30421 2.17052C3.5582 2.05833 3.83276 2.00026 4.11042 2H7.11042C7.59573 1.99522 8.06621 2.16708 8.43418 2.48353C8.80215 2.79999 9.0425 3.23945 9.11042 3.72C9.23704 4.68007 9.47187 5.62273 9.81042 6.53C9.94497 6.88792 9.97408 7.27691 9.89433 7.65088C9.81457 8.02485 9.62928 8.36811 9.36042 8.64L8.09042 9.91C9.51398 12.4135 11.5869 14.4864 14.0904 15.91L15.3604 14.64C15.6323 14.3711 15.9756 14.1858 16.3495 14.1061C16.7235 14.0263 17.1125 14.0555 17.4704 14.19C18.3777 14.5286 19.3204 14.7634 20.2804 14.89C20.7662 14.9585 21.2098 15.2032 21.527 15.5775C21.8441 15.9518 22.0126 16.4296 22.0004 16.92Z"
                                            stroke="#0F5F93" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg> 
                                    
                                </p>
                                
                                <p class="mb-0">
                                <a href="mailto:info@zafco.com" class="text-info">info@zafco.com</a>
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" class="me-3">
                                        <path
                                            d="M2 7L11.4265 13.5986C11.7709 13.8396 12.2291 13.8396 12.5735 13.5986L22 7V18C22 18.5523 21.5523 19 21 19H3C2.44772 19 2 18.5523 2 18V7Z"
                                            stroke="#0F5F93" stroke-linecap="round" stroke-linejoin="round" />
                                        <path
                                            d="M22 4L12.5735 10.5986C12.2291 10.8396 11.7709 10.8396 11.4265 10.5986L2 4H22Z"
                                            stroke="#0F5F93" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    
                                    
                                   
                                </p>
                            </address>
                        </aside>
                        <aside class="col-12 col-md-12 col-lg-6 social-media text-start">
                            <h5>تابعنا</h5>

                            <ul class="social-icons">
                               <li><a href="https://www.facebook.com/ZafcoGlobal" target="_blank"><img src="/images/facebook.svg"></a></li>
                            <li><a href="https://www.instagram.com/zafcoglobal/"><img src="/images/instagram.svg"  target="_blank"></a></li>
                            <li><a href="#"><img src="/images/youtube.svg"  target="_blank"></a></li> 
                            <li><a href="https://www.linkedin.com/company/zafco/"><img src="/images/linkedin.svg"  target="_blank"></a></li>
                        
                            </ul>
                        </aside>
                    </div>-->
                </aside>
                @include('ar.website.contact-form');
            </div>
            
        </div> 
        


       
    </section> 


 @include('layouts.ar.footer')
 </x-ar-website-layout>
