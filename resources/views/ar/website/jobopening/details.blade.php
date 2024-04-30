<x-ar-website-layout>
  @include('layouts.ar.header')
    <section class="inner-banner banner-no-image">
        <div class="banner-caption">
            <h1>{{ $jobOpeningDetails->title_ar }}<span class="text-gradiant">Job Opening</span></h1>
        </div>
    </section>

    <section class="job-page inner-content-area">
        <div class="container-fluid">
        @if (session('success'))
    <div class="col-sm-12">
        <div class="alert  alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    </div>
@endif
            <div class="row">
                <div class="col-12 col-md-4 col-lg-3 sticky-md-top h-100 job-detail-sidebar">
                    <div id="list-example" class="list-group  ">
                        <a class="list-group-item list-group-item-action" href="#job-description">In this Job Posting</a>
                        <a class="list-group-item list-group-item-action" href="#job-about-team">About Team</a>
                        <a class="list-group-item list-group-item-action" href="#job-requirement">Job Requirements</a>
                        <a class="list-group-item list-group-item-action" href="#job-benefits">Benefits</a>
                        <a class="list-group-item list-group-item-action" href="#job-apply">Are you interested</a>
                    </div>
                    <i class='fas fa-long-arrow-alt-left'></i>
                    <h6>
                        <a href="{{ route('ar.about-us.life-at-zafco') }}"><img src="/images/arrow-black.svg"></a> See all Job Openings
                    </h6>
                </div>
                <div class="col-12 col-md-8 col-lg-9 pt-5 pt-5 pt-sm-0">
                    <div data-spy="scroll" data-target="#list-example" data-offset="0" class="scrollspy-example">
                        <div id="job-description">
                            {!! $jobOpeningDetails->description_ar !!}
                        </div>
                        <div id="job-about-team">
                           {!! $jobOpeningDetails->about_team_ar !!}
                        </div>
                        <div id="job-requirement">
                            {!! $jobOpeningDetails->requirement_ar !!}
                        </div>
                        <div id="job-benefits">
                           {!! $jobOpeningDetails->benefits_ar !!}
                        </div>
                    </div>

                    
                    <!--Resume submission form-->

   <!-- <div class="text-left">
    <div class="title-wrap" id="job-apply">
        <h4 class="subtitle text-black">Are you interested?</h4>
    </div>
</div>
<div class="form-job">
@if (session('success'))
    <div class="col-sm-12">
        <div class="alert  alert-success alert-dismissible fade show" role="alert">
           <p>Your application has been sent successfully</p>
        </div>
    </div>
@endif
    <div class="form-group" >
        <h5 class="text-gradiant text-uppercase pb-4">Send with your Updated Portfolio</h5>
        <form id="myForm"  enctype="multipart/form-data" action="{{ route('job-opening.contact')}}" method="POST" >
        @csrf

            <div class="row">
                <div class="col-12 col-md-6 mb-4">
                    <div class="mb-3">
                        <input type="text" id="fname" class="form-control" placeholder="Full name *" name="fname" required>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-4">
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Last name *" name="lname" required>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-4">
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Email *" name="email" required>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-4">
                    <div class="mb-3">
                      

                        
								 <input required placeholder="Enter your Phone Number" id="phone_number" maxlength="12" minlength="10" pattern="[0-9]+" class="form-control" type="text" name="phno" autofocus />
                    			
                    			 <input type="hidden" id="telephone_code" name="telephone_code">
                                

                    </div>
                </div>
                <input type="text" value="{{ $jobOpeningDetails->title }}" name="job_title" hidden>
                <div class="col-12 col-md-6 mb-4">
             <div class="mb-3">
             <div class="mt-4"><label for="resume" class="form-label">Resume*</label>
              <input type="file" class="form-control" id="resume" class="mt-2" name="resume" required>
</div>

             </div>
             
             </div>
             
             <div>
                                    
                                </div>
                                <button onclick="submitForm()" class="btn btn-primary w-100"><span>Send</span></button>
</form>

<script>
    function submitForm() {
     
      var form = document.getElementById("myForm");

    
      form.submit();
      document.getElementById("fname").focus();
    }
  </script> -->
                
            </div>
            
        </div>
        
    </section>


 @include('layouts.ar.footer')
 </x-ar-website-layout>
