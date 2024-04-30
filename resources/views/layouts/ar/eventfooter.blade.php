<?php  use App\Models\Textblock;
?>
<?php  $footerContent = Textblock::find(17);?>
<footer class="re">
        <div class="container-fluid">
            <div class="row">
                <aside class="col-12 col-sm-6 col-lg-3 ft-box">
                    <address>
                        <h5>العنوان</h5>
                        <p>مجموعة زافكو القابضة المحدودة، منطقة جبل علي الحرة (جنوب) - دبي - الإمارات العربية المتحدة</p>
                    </address>
                    <address>
                        <h5>اتصل</h5>
                        <p class="mb-0">هاتف <a href="tel:+971506454098"> 971506454098+</a></p>
                        <p class="mb-0">المكتب<a href="tel:+97148073518"> 97148073518+</a></p>
                        <!-- <p class="mb-0">المكتب<a href="tel:+971506454098">971506454098+</a></p>
                        
                        
                        
                       <p>البريد الإلكتروني <a href="mailto:info@zafco.com">info@zafco.com</a></p> -->
                    </address>
                </aside>
                <aside class="col-12 col-sm-3 col-lg-2 ft-box">
                    <h5>روابط سريعة</h5>
                    <ul class="quick-links">
                        <li><a href="/">الصفحة الرئيسة</a></li>
                        <li><a href="{{ route('about-us.overview') }}">من نحن</a></li>
                        <li><a href="{{ route('blog') }}">مدونات</a></li>
                        <li><a href="{{ route('support.contact') }}">اتصل بنا </a></li>
                    </ul>
                </aside>
                <aside class="col-12 col-sm-3 col-lg-3 ft-box">
                    <h5>منتجات</h5>
                    <ul class="quick-links">
                    @foreach($productList as $key => $productItem)
                        <li>
                        	<a href="{{ route('product.details', $productItem->slug) }}">
                        		{{ $productItem->title_ar }}
                        	</a>
                        </li>
                        @endforeach
                    </ul>
                </aside>
                <aside class="col-12 col-md-12 col-lg-4  ps-lg-4 ft-box">
                    <img src="/images/footer-logo.png">

                    <h5 class="mt-4">{{ $footerContent->title_ar }}</h5>
                    <p>{!! $footerContent->description_ar !!}</p>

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
                           
                             <x-text-input required placeholder="أدخل بريدك الإلكتروني " id="email" class="form-control" type="text" name="email" autofocus value="{{ old('email') }}"/>
                    			 <x-input-error :messages="$errors->get('email')" class="mt-2" />
                               
                            <button class="btn btn-primary"><span>أرسل</span></button>
                        </form>
                    </div>
                </aside>
            </div>
            <section class="copy">
                <div class="row align-items-center">
                    <aside class="col-12 col-md-12 order-last order-lg-first col-lg-6 copyright">
                        <p>جميع الحقوق محفوظة  <span>&#169;</span>
                        <!-- <a href="/privacy-ar" style=" color:#00A0C6;text-decoration:none;cursor:pointer;">Privacy Policy</a> -->
                    </aside>
                    
                    <aside class="col-12 col-md-12 col-lg-6 social-media ">
                        <ul class="social-icons">
                            <li class="pe-3">تابعنا</li>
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