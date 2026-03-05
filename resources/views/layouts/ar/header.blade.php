{{-- <header>

  <div class="container-fluid new">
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
                                  data-bs-toggle="dropdown" aria-expanded="false">منتجات&nbsp;&nbsp;&nbsp;</a>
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
                              <a class="nav-link dropdown-toggle" href="/ar" role="button" data-bs-toggle="dropdown" aria-expanded="false">من نحن&nbsp;&nbsp;&nbsp;</a>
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
                                <li class="nav-item">
                                  <a class="nav-link" href="{{ route('eventar') }}">أحداث</a>
                              </li>
                              <li class="nav-item dropdown">
                                  <a class="nav-link dropdown-toggle" href="/" role="button"
                                  data-bs-toggle="dropdown" aria-expanded="false">اتصل بنا&nbsp;&nbsp;&nbsp;</a>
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
                                      English&nbsp;&nbsp;&nbsp;</span>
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
</header> --}}



<header dir="rtl">

    <div class="container-fluid new">
        <div class="row align-items-center position-relative">
            <aside class="col-7 col-md-3 col-lg-3 logo">
                <a href="/ar">
                <img src="/images/logo1.png" >
                </a>
            </aside>
            <aside class="col-5 col-md-9 col-lg-9 main-menu">
                <nav class="navbar navbar-expand-md navbar-rtl">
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
                                {{-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="/" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">منتجات&nbsp;&nbsp;&nbsp;</a>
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
                                </li> --}}
                                <li class="nav-item dropdown">
                                  <a class="nav-link dropdown-toggle" href="/" role="button"
                                     data-bs-toggle="dropdown" aria-expanded="false">منتجات&nbsp;&nbsp;&nbsp;</a>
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
                                                  <a class="dropdown-item" href="{{ route('ar.product.details', $productItem->slug) }}">
                                                      {{ $productItem->title_ar }}
                                                  </a>
                                              </li>
                                          @else
                                              <li class="dropdown sub-dropdown">
                                                  <a class="dropdown-item dropdown-toggle" href="{{ route('ar.product.details', $productItem->slug) }}">
                                                      {{ $productItem->title_ar }}
                                                  </a>
                                                  <ul class="dropdown-menu" role="menu">
                                                      @foreach($brandList as $brandItem)
                                                          <li>
                                                              <a href="{{ route('ar.brand.details', $brandItem->slug) }}" class="text-black dropdown-item">
                                                                  {{ $brandItem->title_ar }}
                                                              </a>
                                                          </li>
                                                      @endforeach
                                                  </ul>
                                              </li>
                                          @endif
                                      @endforeach
                                  </ul>
                              </li>
                              
                                <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="/ar" role="button" data-bs-toggle="dropdown" aria-expanded="false">من نحن&nbsp;&nbsp;&nbsp;</a>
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
                                  <li class="nav-item">
                                    <a class="nav-link" href="{{ route('eventar') }}">أحداث</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="/" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">اتصل بنا&nbsp;&nbsp;&nbsp;</a>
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
                                        English&nbsp;&nbsp;&nbsp;</span>
                                    </button>
                                    <ul class="dropdown-menu" >
                                
                                    <li><a class="dropdown-item active" href="{{ route('change-language', 'ar') }}"><span>    
                                                                              
                                        
                                    Arabic</span></a></li>
                                        <li><a class="dropdown-item" href="{{ route('change-language', 'en') }}"><span>English</span></a></li>
                                        <li><a class="dropdown-item " href="{{ route('change-language', 'rs') }}"><span>    
                                                                          
                                    
                                            Russian</span></a></li>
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
<style>
/* RTL Navigation Styles for Mobile */
@media (max-width: 767.98px) {
  /* Force RTL text alignment for all nav items */
  [dir="rtl"] .navbar-nav,
  [dir="rtl"] .navbar-nav .nav-link,
  [dir="rtl"] .navbar-nav .dropdown-item {
    text-align: right;
  }
  
  /* Adjust nav items padding and alignment */
  [dir="rtl"] .nav-item {
    width: 100%;
    text-align: right;
  }
  
  [dir="rtl"] .nav-link {
    padding: 0.5rem 1rem 0.5rem 2rem;
    text-align: right;
    width: 100%;
  }
  
  /* Specific styles for nav-link dropdown toggles */
  [dir="rtl"] .nav-link.dropdown-toggle {
    display: flex;
    justify-content: space-between;
    flex-direction: row-reverse;
    padding-left: 1rem;
  }
  
  [dir="rtl"] .nav-link.dropdown-toggle::after {
    position: relative;
    left: 0;
    margin-right: auto;
    margin-left: 1rem;
  }
  
  /* Adjust dropdown menu alignment */
  [dir="rtl"] .dropdown-menu {
    right: 0;
    left: auto;
    width: 100%;
    padding: 0;
  }
  
  [dir="rtl"] .dropdown-item {
    padding: 0.5rem 2rem 0.5rem 1rem;
    text-align: right;
  }
  
  /* Sub-dropdown adjustments */
  [dir="rtl"] .sub-dropdown .dropdown-toggle::after {
    transform: rotate(180deg);
    float: left;
    margin-top: 8px;
  }
  
  [dir="rtl"] .sub-dropdown .dropdown-menu {
    right: 0;
    left: auto;
    margin-right: 1rem;
    margin-left: 0;
  }
  
  /* Menu container adjustments */
  [dir="rtl"] .menu-wrap {
    padding-right: 0;
  }
  
  [dir="rtl"] .navbar-collapse {
    padding-right: 0;
  }
  
  /* Language dropdown specific adjustments */
  [dir="rtl"] .language .dropdown-toggle::after {
    float: left;
    margin-right: 0.5em;
    margin-left: 0;
  }
  
  /* Adjust hamburger menu lines alignment */
  [dir="rtl"] .navbar-toggler {
    margin-left: 0;
    margin-right: auto;
  }
  
  [dir="rtl"] .navbar-toggler .line {
    margin-left: 0;
    margin-right: auto;
  }
}

/* Additional styles for dropdown animations */
@media (max-width: 767.98px) {
  [dir="rtl"] .dropdown-menu {
    transform-origin: top right;
    animation: dropdownFadeIn 0.2s ease-in-out;
  }
  
  @keyframes dropdownFadeIn {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
}

/* Force RTL alignment for all menu items even in larger screens */
[dir="rtl"] .navbar-nav,
[dir="rtl"] .navbar-nav .nav-link,
[dir="rtl"] .navbar-nav .dropdown-item {
  text-align: right !important;
}
</style>