<div class="sidebar sidebar-dark sidebar-fixed" id="sidebar">
      <div class="sidebar-brand d-none d-md-flex">
        <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
		</a>
      </div>
      <ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">
        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-speedometer"></use>
            </svg> Dashboard</a></li>
         
        <li class="nav-title">Modules</li>
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> Home Page</a>
          <ul class="nav-group-items">
            <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.home-banner')?'active':'' }}" href="{{ route('admin.home-banner') }}">
            		<span class="nav-icon"></span> 
            		Home Banner
            	</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('admin.banner_button.index') ? 'active' : '' }}" 
                href="{{ route('admin.banner_button.index') }}">
                 <span class="nav-icon"></span> 
                 Banner Button
             </a>
            </li>
          </ul>
        </li>
         
         <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> Brands</a>
          <ul class="nav-group-items">
             
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.brand')?'active':'' }}" href="{{ route('admin.brand') }}">
            		<span class="nav-icon"></span> 
            		Brands
            	</a>
            	
            </li>
            
            <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.brand-faq')?'active':'' }}" href="{{ route('admin.brand-faq') }}">
            		<span class="nav-icon"></span> 
            		FAQs
            	</a>
            	
            </li>
            
            
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.brand-catalogue')?'active':'' }}" href="{{ route('admin.brand-catalogue') }}">
            		<span class="nav-icon"></span> 
            		Brand Catalogue
            	</a>
            	
            </li>
            
            <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.brand-catalogue-download')?'active':'' }}" href="{{ route('admin.brand-catalogue-download') }}">
            		<span class="nav-icon"></span> 
            	 Catalogue Downloads
            	</a>
            	
            </li>
            
            
          </ul>
        </li>
        
         <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> Blogs </a>
          <ul class="nav-group-items">
             
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.blog')?'active':'' }}" href="{{ route('admin.blog') }}">
            		<span class="nav-icon"></span> 
            		Blogs
            	</a>
            	
            </li>
          </ul>
        </li>


         <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> Testimonial </a>
          <ul class="nav-group-items">
             
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.testimonial')?'active':'' }}" href="{{ route('admin.testimonial') }}">
            		<span class="nav-icon"></span> 
            	  Testimonial
            	</a>
            	
            </li>
          </ul>
        </li>


        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> Events </a>
          <ul class="nav-group-items">
             
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.event')?'active':'' }}" href="{{ route('admin.event') }}">
            		<span class="nav-icon"></span> 
            		Events
            	</a>
            	
            </li>
          </ul>
        </li>


        
        
        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> News </a>
          <ul class="nav-group-items">
             
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.news')?'active':'' }}" href="{{ route('admin.news') }}">
            		<span class="nav-icon"></span> 
            		News
            	</a>
            	
            </li>
          </ul>
        </li>
        
        
         <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> Job Openings </a>
          <ul class="nav-group-items">
             
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.job-opening')?'active':'' }}" href="{{ route('admin.job-opening') }}">
            		<span class="nav-icon"></span> 
            		Job Openings
            	</a>
            	
            </li>
            <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.job-opening')?'active':'' }}" href="{{ route('admin.job-applications') }}">
            		<span class="nav-icon"></span> 
            		Job Applications
            	</a>
            	
            </li>
          </ul>
        </li>
        
        
        
         <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> Enquiries </a>
          <ul class="nav-group-items">
             
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.contact-us')?'active':'' }}" href="{{ route('admin.contact-us') }}">
            		<span class="nav-icon"></span> 
            		Contact Us
            	</a>
            	
            </li>
          </ul>
        </li>
        
        
         <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> Products </a>
          <ul class="nav-group-items">
             
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.product')?'active':'' }}" href="{{ route('admin.product') }}">
            		<span class="nav-icon"></span> 
            		Products
            	</a>
            	
            </li>

            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.sub-products.index') }}">
                  <i class="fas fa-list-ul"></i> Sub-products
              </a>
          </li>
            
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.product-our-brand')?'active':'' }}" href="{{ route('admin.product-our-brand') }}">
            		<span class="nav-icon"></span> 
            		Our Brands
            	</a>
            </li>
            
            <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.product-partner-brand')?'active':'' }}" href="{{ route('admin.product-partner-brand') }}">
            		<span class="nav-icon"></span> 
            		Partner Brands
            	</a>
            </li>
            
            <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.brand-product-catalogue')?'active':'' }}" href="{{ route('admin.brand-product-catalogue') }}">
            		<span class="nav-icon"></span> 
            		Brand Product Catalogue
            	</a>
            </li>
            
          </ul>
        </li>
         
         <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> Warranty Cards </a>
          <ul class="nav-group-items">
             
              <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.country')?'active':'' }}" href="{{ route('admin.country') }}">
            		<span class="nav-icon"></span> 
            		Country
            	</a>
            	
            </li>
            
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.brand-product-warranty-card')?'active':'' }}" href="{{ route('admin.brand-product-warranty-card') }}">
            		<span class="nav-icon"></span> 
            		Warranty Cards
            	</a>
            	
            </li>
          </ul>
        </li>
        
        
         
          <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> About Us</a>
          <ul class="nav-group-items">
             
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.aboutus')?'active':'' }}" href="{{ route('admin.aboutus') }}">
            		<span class="nav-icon"></span> 
            		Overview
            	</a>
            	
            </li>
            
            <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.mission')?'active':'' }}" href="{{ route('admin.mission') }}">
            		<span class="nav-icon"></span> 
            		Mission & Vision
            	</a>
            	
            </li>
            
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.value')?'active':'' }}" href="{{ route('admin.value') }}">
            		<span class="nav-icon"></span> 
            		Values
            	</a>
            	
            </li>
            
            
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.milestone')?'active':'' }}" href="{{ route('admin.milestone') }}">
            		<span class="nav-icon"></span> 
            		Milestones
            	</a>
            	
            </li>
          </ul>
        </li>
         
         
         <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
            <svg class="nav-icon">
              <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
            </svg> CMS</a>
          <ul class="nav-group-items">
             
             <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.textblock')?'active':'' }}" href="{{ route('admin.textblock') }}">
            		<span class="nav-icon"></span> 
            		Textblocks
            	</a>
            </li>
            <li class="nav-item">
            	<a class="nav-link {{ request()->routeIs('admin.textblock')?'active':'' }}" href="{{ route('admin.addprivacy') }}">
            		<span class="nav-icon"></span> 
            		Privacy Policy
            	</a>
            </li>
          </ul>
        </li>


        <li class="nav-group"><a class="nav-link nav-group-toggle" href="#">
          <svg class="nav-icon">
            <use xlink:href="/assets/admin/vendors/@coreui/icons/svg/free.svg#cil-puzzle"></use>
          </svg> Wallpaper</a>
        <ul class="nav-group-items">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.wallpaper')?'active':'' }}" href="{{ route('admin.wallpaper') }}">
              <span class="nav-icon"></span> 
              Wallpaper
            </a>
          </li>
        </ul>
      </li>
         
        
         
         
         
          
      </ul>
    </div>