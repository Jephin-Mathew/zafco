<?php  use App\Models\Textblock;
?>
<?php  $footerContent = Textblock::find(17);?>
<style>
footer .copy{
padding-left:30px;
padding-right:30px;
}
</style>
<footer>
        <div class="container-fluid">
            <div class="row" style="padding-left:90px;padding-right:90px;">
                <aside class="col-12 col-sm-6 col-lg-3 ft-box" style="text-align:left;">
                    <address>
                        <h5 style="color: #6d6e71;">Address</h5>
                        <p>ZAFCO Group Holdings Ltd، Jebel Ali Free Zone (South) - Dubai - United Arab Emirates 
            
                        </p>
                    </address>
                    <!-- <address>
                        <h5>Contact</h5>
                        <p class="mb-0">Phone: <a href="tel:+971506454098">+971506454098</a></p>
                        <p class="mb-0">Office: <a href="tel:+97148073518">+97148073518</a></p>
                    </address> -->
                </aside>
                <aside class="col-12 col-sm-3 col-lg-2 ft-box" style="text-align:left;">
                    <h5 style="color: #6d6e71;">Quick links</h5>
                    <ul class="quick-links">
                        <li><a href="/">Home</a></li>
                        <li><a href="{{ route('about-us.overview') }}">About Us</a></li>
                        <li><a href="{{ route('blog') }}">Blogs</a></li>
                        <li><a href="{{ route('support.contact') }}">Contact Us</a></li>
                    </ul>
                </aside>
                <aside class="col-12 col-sm-3 col-lg-3 ft-box" style="text-align:left;">
                    <h5 style="color: #6d6e71;">Products</h5>
                    <ul class="quick-links">
                    @foreach($productList as $key => $productItem)
                        <li>
                        	<a href="{{ route('product.details', $productItem->slug) }}">
                        		{{ $productItem->title }}
                        	</a>
                        </li>
                        @endforeach
                    </ul>
                </aside>
                <aside class="col-12 col-md-12 col-lg-4  ps-lg-4 ft-box">
                    <img src="/images/footer-logo.png">

                    <h5 class="mt-4" style="color: #6d6e71;">{{ $footerContent->title }}</h5>
                    <p>{!! $footerContent->description !!}</p>

                    <div class="newsletter">
                    
@if (session('success_email_subscribe'))
    <div class="col-sm-12">
        <div class="alert  alert-success alert-dismissible fade show" role="alert">
            {{ session('success_email_subscribe') }}
        </div>
    </div>
@endif

@if (session('error_email_subscribe'))
    <div class="col-sm-12">
        <div class="alert  alert-danger alert-dismissible fade show" role="alert">
            {{ session('error_email_subscribe') }}
        </div>
    </div>
@endif
    
                         <form id="contact-us" method="POST"  action="{{ route('subscribe') }}">
                             @csrf
                           
                             <x-text-input required placeholder="Enter your email" id="email" class="form-control" type="text" name="email" autofocus value="{{ old('email') }}"/>
                    			 <x-input-error :messages="$errors->get('email')" class="mt-2" />
                               
                            <button class="btn btn-primary"><span>Send</span></button>
                        </form>
                    </div>
                </aside>
            </div>
            
            <section class="copy">
                <div class="row align-items-center">
                    <aside class="col-12 col-md-12 order-last order-lg-first col-lg-6 copyright" style="text-align:left;">
                        <p>All rights reserved <span>&#169;</span><?= date("Y"); ?>
                        <a href="/privacy" style=" color:#00A0C6;text-decoration:none;cursor:pointer;">Privacy Policy</a>
                    </aside>
                    <aside class="col-12 col-md-12 col-lg-6 social-media " >
                        <ul class="social-icons">
                            <li class="pe-3">Follow Us</li>
                            <li><a href="https://www.facebook.com/ZafcoGlobal" target="_blank"><img src="/images/facebook.svg"></a></li>
                            <li><a href="https://www.instagram.com/zafcoglobal/"><img src="/images/instagram.svg"  target="_blank"></a></li>
                            <!-- <li><a href="#"><img src="/images/youtube.svg"  target="_blank"></a></li> -->
                            <li><a href="https://www.linkedin.com/company/zafco/"><img src="/images/linkedin.svg"  target="_blank"></a></li>
                        </ul>
                    </aside>
                </div>
            </section>

        </div>
    </footer>