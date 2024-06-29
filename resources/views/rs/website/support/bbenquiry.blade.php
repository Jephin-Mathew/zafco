
<x-rs-website-layout>
    @include('layouts.rs.header')
  
   <section class="get-in-touch contact-inner">
  
          <div class="container-fluid position-relative  h-100">
              <div class="row align-content-center h-100">
                  <aside class="col-12 col-md-12 col-lg-7">
                      <div class="title-wrap align-self-center">
                          <h3 class="subtitle">{{ $content->title_rs }}</h3>
                          <h2>{!! $content->description_rs !!}</h2>
                      </div>
                      <div class="ft-box row align-items-end">
                          <aside class="col-12 col-md-12 col-lg-6">
                              <address class="mt-4">
                                  <h5>Address</h5>
                                  <p> <strong>ZAFCO Group Holdings Ltd، Jebel Ali Free Zone (South) - Dubai - United Arab Emirates</strong></p>
                              </address>
                              <address class="mt-4 mb-0">
                                  <h5 class="mt-2">Contact</h5>
                                  <p class="mb-3">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" class="me-3">
                                          <path
                                              d="M2 7L11.4265 13.5986C11.7709 13.8396 12.2291 13.8396 12.5735 13.5986L22 7V18C22 18.5523 21.5523 19 21 19H3C2.44772 19 2 18.5523 2 18V7Z"
                                              stroke="#0F5F93" stroke-linecap="round" stroke-linejoin="round" />
                                          <path
                                              d="M22 4L12.5735 10.5986C12.2291 10.8396 11.7709 10.8396 11.4265 10.5986L2 4H22Z"
                                              stroke="#0F5F93" stroke-linecap="round" stroke-linejoin="round" />
                                      </svg> <a href="tel:+971506454098" class="text-info">+971506454098</a>
                                  </p>
                                  <p class="mb-0">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" class="me-3">
                                          <path
                                              d="M15.0504 5C16.0272 5.19057 16.9248 5.66826 17.6285 6.37194C18.3322 7.07561 18.8099 7.97326 19.0004 8.95M15.0504 1C17.0797 1.22544 18.972 2.13417 20.4167 3.57701C21.8613 5.01984 22.7724 6.91101 23.0004 8.94M22.0004 16.92V19.92C22.0016 20.1985 21.9445 20.4742 21.8329 20.7293C21.7214 20.9845 21.5577 21.2136 21.3525 21.4019C21.1473 21.5901 20.905 21.7335 20.6412 21.8227C20.3773 21.9119 20.0978 21.9451 19.8204 21.92C16.7433 21.5856 13.7874 20.5341 11.1904 18.85C8.77425 17.3147 6.72576 15.2662 5.19042 12.85C3.5004 10.2412 2.44866 7.27099 2.12042 4.18C2.09543 3.90347 2.1283 3.62476 2.21692 3.36162C2.30555 3.09849 2.44799 2.85669 2.63519 2.65162C2.82238 2.44655 3.05023 2.28271 3.30421 2.17052C3.5582 2.05833 3.83276 2.00026 4.11042 2H7.11042C7.59573 1.99522 8.06621 2.16708 8.43418 2.48353C8.80215 2.79999 9.0425 3.23945 9.11042 3.72C9.23704 4.68007 9.47187 5.62273 9.81042 6.53C9.94497 6.88792 9.97408 7.27691 9.89433 7.65088C9.81457 8.02485 9.62928 8.36811 9.36042 8.64L8.09042 9.91C9.51398 12.4135 11.5869 14.4864 14.0904 15.91L15.3604 14.64C15.6323 14.3711 15.9756 14.1858 16.3495 14.1061C16.7235 14.0263 17.1125 14.0555 17.4704 14.19C18.3777 14.5286 19.3204 14.7634 20.2804 14.89C20.7662 14.9585 21.2098 15.2032 21.527 15.5775C21.8441 15.9518 22.0126 16.4296 22.0004 16.92Z"
                                              stroke="#0F5F93" stroke-linecap="round" stroke-linejoin="round" />
                                      </svg> <a href="mailto:info@zafco.com" class="text-info">info@zafco.com</a>
                                  </p>
                              </address>
                          </aside>
                          <aside class="col-12 col-md-12 col-lg-6 social-media text-start">
                              <h5>Follow Us</h5>
  
                              <ul class="social-icons">
                               <li><a href="https://www.facebook.com/ZafcoGlobal" target="_blank"><img src="/images/facebook.svg"></a></li>
                              <li><a href="https://www.instagram.com/zafcoglobal/"><img src="/images/instagram.svg"  target="_blank"></a></li>
                              <!-- <li><a href="#"><img src="/images/youtube.svg"  target="_blank"></a></li> -->
                              <li><a href="https://www.linkedin.com/company/zafco/"><img src="/images/linkedin.svg"  target="_blank"></a></li>
                          
                              </ul>
                          </aside>
                      </div>
                  </aside>
                  <aside class="col-12 col-md-12 col-lg-5">
                      <div class="get-in-form">
                          <div class="form-group">
                              <h3 class="subtitle">Enter your details here</h3>
                              <form>
                                  <div class="mb-3">
                                      <input type="text" class="form-control" placeholder="Name">
                                  </div>
                                  <div class="mb-3">
                                      <input type="email" class="form-control" placeholder="Email">
                                  </div>
                                  <div class="mb-3">
                                      <input type="tel" class="form-control" placeholder="Phone">
                                  </div>
                                  <div class="mb-3">
                                      <input type="text" class="form-control" placeholder="Subject">
                                  </div>
                                  <div class="mb-3">
                                      <textarea class="form-control" placeholder="Message"></textarea>
                                  </div>
                                  <div>
                                      <button type="submit" class="btn btn-primary w-100"><span>Send</span></button>
                                  </div>
                              </form>
                          </div>
                      </div>
                  </aside>
              </div>
          </div>
      </section>
  
  
   @include('layouts.rs.footer')
   </x-rs-website-layout>