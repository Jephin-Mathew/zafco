<x-website-layout>
  @include('layouts.header')
      <section class="inner-banner-imgonly" style="background-repeat: no-repeat;background-position: center center;background-size: cover;background-image: url({{url('/images')}}/zafco.jpg);">
    </section>
    <!-- <section class="inner-banner banner-no-image">
        <div class="banner-caption">
            <h1><span class="text-gradiant">Job Opening</span>{{ $jobOpeningDetails->title}}</h1>
        </div>
    </section> -->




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
                        <a class="list-group-item list-group-item-action" href="#job-description">Job Responsibilities</a>
                        <a class="list-group-item list-group-item-action" href="#job-requirement">Qualification</a>
                        <a class="list-group-item list-group-item-action" href="#job-apply">Are you interested?</a>
                       <!-- <a class="list-group-item list-group-item-action" href="#job-benefits">Benefits</a> -->
                       
                    
                    <a href="{{ route('about-us.life-at-zafco') }}" style=" color:inherit;
    text-decoration: none;" class="list-group-item list-group-item-action" ><img src="/images/arrow-black.svg" >&nbsp;See all Job Openings</a> 
                    </div>
                 
                    
                </div>
                
                <div class="col-12 col-md-8 col-lg-9 pt-5 pt-5 pt-sm-0">
                    <div data-spy="scroll" data-target="#list-example" data-offset="0" class="scrollspy-example">
                        <div id="job-description">
                            {!! $jobOpeningDetails->description !!}
                        </div>
                        <div id="job-about-team">
                           {!! $jobOpeningDetails->about_team !!}
                        </div>
                        <div id="job-requirement">
                            {!! $jobOpeningDetails->requirement !!}
                        </div>
                        <div id="job-benefits">
                           {!! $jobOpeningDetails->benefits !!}
                        </div>
                    </div>
                    <div class="text-left">
    <div class="title-wrap" id="job-apply">
        <h4 class="subtitle text-black">Are you interested?</h4>
    </div>
</div>
<h5 >
    Forward your resume to - 
    <a href="mailto:shally.lydia@zafco.com" >
        shally.lydia@zafco.com
    </a>
</h5>


{{-- <div class="form-job">
@if (session('success'))
    <div class="col-sm-12">
        <div class="alert  alert-success alert-dismissible fade show" role="alert">
           <p>Your application has been sent successfully</p>
        </div>
    </div>
@endif
    <div class="form-group" >
        <h5 class="text-gradiant text-uppercase pb-4">send us your updated resume</h5>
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
                        <!-- <input type="text" class="form-control" placeholder="Phone *" name="phno" required> -->

                        
								 <input required placeholder="Enter your Phone Number" id="phone_number" maxlength="12" minlength="10" pattern="[0-9]+" class="form-control" type="text" name="phno" autofocus />
                    			
                    			 <input type="hidden" id="telephone_code" name="telephone_code">
                                

                    </div>
                </div>
                <input type="text" value="{{ $jobOpeningDetails->title }}" name="job_title" hidden>
                <div class="col-12 col-md-6 mb-4">
             <div class="mb-3">
             <div class="mt-4"><label for="resume" class="form-label">Resume*(pdf)</label>
              <input type="file" class="form-control" id="resume" class="mt-2" name="resume" required>
</div>

             </div>
             
            
             </div>
             
                 </div><div  style=" margin: auto;width: 60%;padding: 10px;">
                                <button onclick="submitForm()" class="btn btn-primary w-50" style="margin-left:60px;"><span>Send</span></button>
                    </div>
                               
                              
</form>

<script>
    function submitForm() {
      // Get the form element
      var form = document.getElementById("myForm");

      // Perform any validation or additional logic before submission
      // ...

      // Submit the form
      form.submit();
      document.getElementById("fname").focus();
    }
  </script>
                
            </div>
            
        </div> --}}


        
    </section>

    
     @if (count($jobOpenings) > 1)
    <section class="currentOpenings">
        <div class="container-sm">
            <div class="title-wrap">
                <h3>Other Openings </h3>
            </div>
            <div class="accordion accordion-flush" id="accordionFlushExample">
            	@foreach($jobOpenings as $item)
                @if($item->id != $jobOpeningDetails->id)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#flush-collapse{{ $item->id }}" aria-expanded="false" aria-controls="flush-collapse{{$item->id}}">
                            <span class="h5 text-uppercase">{{ $item->title }}</span>
                            {!! $item->sub_title !!}
                        </button>
                    </h2>
                    <div id="flush-collapse{{$item->id}}" class="accordion-collapse collapse" aria-labelledby="flush-heading{{$item->id}}"
                        data-bs-parent="#flush-heading{{$item->id}}">
                        <div class="accordion-body">
                           {!! $item->short_description !!}
                           
                           <br><br>
                           <a href="{{ route('job-opening.details', $item->slug) }}" class="btn btn-primary">
                           	<span>Read More</span>
                           </a>
                        </div>
                    </div>
                </div>
                @endif
				@endforeach
                 
            </div>
        </div>
    </section>
    @endif


 @include('layouts.footer')
 </x-website-layout>
