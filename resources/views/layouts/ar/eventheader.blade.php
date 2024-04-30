<header style=" background-color: rgba(207, 207, 207, 0.8);margin-top:-90px;">

        <div class="container-fluid">
            <div class="row align-items-center position-relative">
                <aside class="col-7 col-md-3 col-lg-3 logo">
                    <a href="/ar">
                    <img src="/images/logo1.png" style="margin-top:0;width:300px;" >
                    </a>
                </aside>
                <aside class="col-5 col-md-9 col-lg-9 main-menu" style="margin-left: auto;">
                    <nav class="navbar navbar-expand-md" >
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
                                        data-bs-toggle="dropdown" aria-expanded="false">منتجات</a>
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
                                    <a class="nav-link dropdown-toggle" href="/ar" role="button" data-bs-toggle="dropdown" aria-expanded="false">من نحن</a>
                                        <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('ar.about-us.overview') }}">نظرة عامة</a></li>
                                            <li><a class="dropdown-item" href="{{ route('ar.about-us.vision-mission') }}">الرؤية والرسالة</a>
                                            </li>
                                            <li><a class="dropdown-item" href="{{ route('ar.about-us.life-at-zafco') }}">الحياة في زافكو</a></li>
                                        </ul>
                                    </li>
                                      <li class="nav-item">
                                      <a class="nav-link" href="{{ route('ar.blog') }}">مدونات</a>
                                    </li>
                                    <!-- <li class="nav-item">
                                        <a class="nav-link" href="{{ route('eventar') }}">Events</a>
                                    </li> -->
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="/" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">اتصل بنا </a>
                                        <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('ar.support.catalogue') }}">كتالوچات</a></li>
                                           <!--  <li><a class="dropdown-item" href="{{ route('ar.support.technicalinfo') }}">Technical info</a></li> -->
                                            <!-- <li><a class="dropdown-item" href="{{ route('ar.support.warranty-center') }}">Warranty Center</a></li> -->
                                            <!-- <li><a class="dropdown-item" href="{{ route('ar.news') }}">Media Center</a></li> -->
                                            <li><a class="dropdown-item" href="{{ route('ar.support.contact') }}">اتصل</a></li>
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