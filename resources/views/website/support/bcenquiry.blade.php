<x-website-layout>
    @include('layouts.header')
    <style>
        .new{
            background-color: rgba(207, 207, 207, 0.8);
        }
    </style>
                    
       @include('website.contact2')


       <section class="address-area">
        <div class="container-fluid">
            <div class="row address-in">
            <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                        <h3>UAE</h3>
                        <h5>Dubai</h5>
                        <p>ZAFCO Group Holdings Ltd، Jebel Ali Free Zone (South) - Dubai - United Arab Emirates </p>
                        <p>Phone:<a href="tel:048073518"> 04 807 3518 </a></p>
                        <p>4th Street - Al Quoz - Al Quoz Industrial Area 4 - Dubai - United Arab Emirates</p>
                        <p>Phone:<a href="tel:8009334733"> 800 9334 733</a></p>
                        <h5>Abu Dhabi</h5>
                        <p>Mussafah Industrial area – 14, P.O.BOX:8644 </p>
                        <p>Abu Dhabi - United Arab Emirates</p>
                        {{-- <p>Phone:<a href="tel:"> 8009334733</a></p> --}}
                    </address>
                     
                </aside>
                <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                        <h3>Saudi Arabia</h3>
                        <h5>Riyadh</h5>
                        <p>Aswaq Aljazeerah, Prince <br>Mohammed Bin Abdulrahman St.<br>
                            P.O. Box 8162, Riyadh 12662,KSA </p>
                            <p>Phone:<a href="tel:+966 59327 7726"> +966 59327 7726</a></p>   
                         <h5>Jeddah</h5>
                        <p>Saudi Business Center,<br> Madinah Road. P.O. Box 23457,<br>
                            Jeddah 21426, KSA</p>
                            <p>Phone:<a href="tel:+966 59333 8649"> +966 59333 8649</a></p>
                        <h5>Dammam</h5>
                        <p>Alrayan Clock Tower ,Othman Ibn Affan St.<br>
                            Dammam 32253 KSA</p>
                            <p>Phone:<a href="tel:+966 59376 6650"> +966 59376 6650</a></p> 
                    </address>
                     
                </aside>
                {{-- <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                        <h5>Dammam</h5>
                        <p>Alrayan Clock Tower ,Othman Ibn Affan St.<br>
                            Dammam 32253 KSA</p>
                            
                    </address>
                     
                </aside> --}}


                <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                        <h3>Kazakhstan</h3>
                        <p>Building 3, Rustavely Street,<br> Almaty City, Republic of Kazakhstan</p>
                        <p>Phone:<a href="tel:+7 747 055 0956"> +7 747 055 0956</a></p> 
                    </address>
                </aside>


                <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                        <h3>North America & EU</h3>
                        <p>Zafco International LLC 3200 NW 67th Ave Bldg 2; Suite 260 Miami, FL 33122</p>
                        <p>Phone: <a href="tel:+1 (305) 406 3811">+1 (305) 406 3811</a><br>
                        Email: <a href="mailto:communications@zafco.com">communications@zafco.com</a></p>
                    </address>
                </aside>
                
                

                
                {{-- <aside class="col-12 col-sm-4 col-lg-3 ft-box">
                    <address>
                       <!-- <h5>Jeddah</h5> -->
                        <p>Saudi Business Center,<br> Madinah Road. P.O. Box 23457,<br>
                            Jeddah 21426, KSA
                        </p>
                    </address>
                     
                </aside> --}}
                
            </div>
             
        </div>
    </section>   
                     

    @include('layouts.footer')
</x-website-layout>    