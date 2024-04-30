
<x-website-layout>
  @include('layouts.contactheader')

<style>
header .main-menu .navbar #navbarNav .navbar-nav .nav-item .nav-link{
color:#404040 !important;
}
</style>

<section class="get-in-touch contact-inner" >
	<div class="container-fluid position-relative h-100">
		<div class="row align-content-center h-100" >
			<aside class="col-12 col-lg-12">
                    <div class="title-wrap align-self-center">
                        
                        <!-- 
                        <h3 class="subtitle wow fadeInDown" style="visibility: visible; animation-name: fadeInDown;">Let’s Connect &amp; Collaborate</h3>
                         -->
                        <h2 class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">Let’s Connect &amp; <span class="text-gradiant">Collaborate</span></h2>

                    </div>

                </aside>
                
                    @include('website.contact-page-form')
		</div>
	
	</div>

</section>

                
                
                <section class="address-area">
        <div class="container-fluid">
            <div class="row address-in">
            <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                        <h5>UAE</h5>
                        <p>ZAFCO Group Holdings Ltd، Jebel Ali Free Zone (South) - Dubai - United Arab Emirates </p>
                    </address>
                     
                </aside>
                <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                        <h5>Saudi Arabia</h5>
                        <p>Aswaq Aljazeerah, Prince <br>Mohammed Bin Abdulrahman St.<br>
                            P.O. Box 8162, Riyadh 12662,KSA </p>
                    </address>
                     
                </aside>
                <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                        <h5>Dammam</h5>
                        <p>Alrayan Clock Tower ,Othman Ibn Affan St.<br>
                            Dammam 32253 KSA</p>
                    </address>
                     
                </aside>
                <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                        <h5>North America & EU</h5>
                        <p>Zafco International LLC 3200 NW 67th Ave Bldg 2; Suite  260 Miami, FL 33122 </p>
                    </address>
                </aside>
                
                
                <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                        <h5>Kazakhstan</h5>
                        <p>Building 3, Rustavely Street,<br> Almaty City, Republic of Kazakhstan</p>
                    </address>
                </aside>
                
                <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                       <!-- <h5>Jeddah</h5> -->
                        <p>Saudi Business Center,<br> Madinah Road. P.O. Box 23457,<br>
                            Jeddah 21426, KSA
                        </p>
                    </address>
                     
                </aside>
                
            </div>
             
        </div>
    </section>
                
 

 @include('layouts.footer')
 </x-website-layout>
