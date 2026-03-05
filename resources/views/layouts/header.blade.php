{{-- 
<header>
    
        <div class="container-fluid new ">
            <div class="row align-items-center position-relative">
                <aside class="col-7 col-md-3 col-lg-3 logo">
                    <a href="/">
                    <img src="/images/logo1.png" class="grey-logo">
                    <img src="/images/whitelogo.png" class="white-logo">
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
                                            data-bs-toggle="dropdown" aria-expanded="false">Products</a>
                                        <ul class="dropdown-menu">
                                        	@foreach($productList as $productItem)
                                        	<?php $brandList = DB::select("select b.* from brands as b where b.id in (select brand_id from product_our_brands where product_id = ".$productItem->id.") || b.id in (select brand_id from product_partner_brands where product_id = ".$productItem->id.") order by b.priority;");
                                        	?>
                                        	 
        		<?php if(empty($brandList)){?>
                                            <li>
                                            	<a class="dropdown-item" href="{{ route('product.details', $productItem->slug) }}">
                                            	{{ $productItem->title }}
                                            	</a>
                                            </li>
                                            
				<?php }else {?>
                                            
                                            
                                        <li class="dropdown sub-dropdown">
                                            	<a class="dropdown-item dropdown-toggle"
                                                    href="{{ route('product.details', $productItem->slug) }}">
                                                    	{{ $productItem->title }}</a>
                                                <ul class=" dropdown-menu " role="menu">
                                                @foreach($brandList as $brandItem)
                                                    <li><a href="{{ route('brand.details', $brandItem->slug) }}" class="text-black dropdown-item">
                                                    
                                                    {{ $brandItem->title }}
                                                    
                                                    </a></li>
                                                    
                                                          
                                                        @endforeach
                                                        
                                                </ul>
                                            </li>
                                            
                                                 
				<?php } ?>
                                            
					
											@endforeach
                                        </ul>
                                    </li>
                                  
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="/" role="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">About Us</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('about-us.overview') }}">Overview</a></li>
                                            <li><a class="dropdown-item" href="{{ route('about-us.vision-mission') }}">Vision & Mission</a>
                                            </li>
                                            <li><a class="dropdown-item" href="{{ route('about-us.life-at-zafco') }}">Life at Zafco</a></li>
                                        </ul>
                                    </li>
                                      <li class="nav-item">
                                        <a class="nav-link" href="{{ route('blog') }}">Blogs</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('event') }}">Events</a>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="/" role="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">Contact Us</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('support.catalogue') }}">Catalogs</a></li>
                                           <!--  <li><a class="dropdown-item" href="{{ route('support.technicalinfo') }}">Technical info</a></li> -->
                                            <!-- <li><a class="dropdown-item" href="{{ route('support.warranty-center') }}">Warranty Center</a></li> -->
                                            <!-- <li><a class="dropdown-item" href="{{ route('news') }}">Media Center</a></li> -->
                                            <li><a class="dropdown-item" href="{{ route('support.contact') }}">Contact</a></li>
                                           <!--  <li><a class="dropdown-item" href="{{ route('support.b2c-enquiry') }}">B2C</a></li> -->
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
                                    
                                            <li><a class="dropdown-item active" href="{{ route('change-language', 'en') }}"><span>   
                                                                                  
                                            
                                            English</span></a></li>
                                            <li><a class="dropdown-item" href="{{ route('change-language', 'ar') }}"><span>Arabic</span></a></li>
                                            <li><a class="dropdown-item" href="{{ route('change-language', 'rs') }}"><span>Russian</span></a></li>
                                        </ul>
                                    </div>
                                </div>  
                            </div>
                        </div>
                    </nav>

                </aside>

            </div>
        </div>
    </header> --}}


    
{{-- Header that hides pcr and tcr --}}
    <header>
        <div class="container-fluid new">
            <div class="row align-items-center position-relative">
                <aside class="col-7 col-md-3 col-lg-3 logo">
                    <a href="/">
                        <img src="/images/logo1.png" class="grey-logo">
                        <img src="/images/whitelogo.png" class="white-logo">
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
                                    <!-- Products Dropdown -->
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="/" role="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">Products</a>
                                        <ul class="dropdown-menu">
                                            @foreach($productList as $productItem)
                                                @if($productItem->id == 8 || $productItem->id == 9)
                                                    @continue
                                                @endif
    
                                                @php
                                                    $brandList = DB::select("select b.* from brands as b where b.id in (select brand_id from product_our_brands where product_id = " . $productItem->id . ") OR b.id in (select brand_id from product_partner_brands where product_id = " . $productItem->id . ") order by b.priority");
                                                @endphp
    
                                                @if(empty($brandList))
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('product.details', $productItem->slug) }}">
                                                            {{ $productItem->title }}
                                                        </a>
                                                    </li>
                                                @else
                                                    <li class="dropdown sub-dropdown">
                                                        <a class="dropdown-item dropdown-toggle" href="{{ route('product.details', $productItem->slug) }}">
                                                            {{ $productItem->title }}
                                                        </a>
                                                        <ul class="dropdown-menu" role="menu">
                                                            @foreach($brandList as $brandItem)
                                                                <li>
                                                                    <a href="{{ route('brand.details', $brandItem->slug) }}" class="text-black dropdown-item">
                                                                        {{ $brandItem->title }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </li>
    
                                    <!-- About Us Dropdown -->
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="/" role="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">About Us</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('about-us.overview') }}">Overview</a></li>
                                            <li><a class="dropdown-item" href="{{ route('about-us.vision-mission') }}">Vision & Mission</a></li>
                                            <li><a class="dropdown-item" href="{{ route('about-us.life-at-zafco') }}">Life at Zafco</a></li>
                                        </ul>
                                    </li>
    
                                    <!-- Blogs -->
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('blog') }}">Blogs</a>
                                    </li>
    
                                    <!-- Events -->
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('event') }}">Events</a>
                                    </li>
    
                                    <!-- Contact Us Dropdown -->
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="/" role="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">Contact Us</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('support.catalogue') }}">Catalogs</a></li>
                                            <li><a class="dropdown-item" href="{{ route('support.contact') }}">Contact</a></li>
                                        </ul>
                                    </li>
                                </ul>
    
                                <!-- Language Dropdown -->
                                <div class="language">
                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <span> English</span>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item active" href="{{ route('change-language', 'en') }}">
                                                    <span> English</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('change-language', 'ar') }}">
                                                    <span>Arabic</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('change-language', 'rs') }}">
                                                    <span>Russian</span>
                                                </a>
                                            </li>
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
    