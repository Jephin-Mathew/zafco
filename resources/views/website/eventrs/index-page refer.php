
<x-website-layout>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
      
      @include('layouts.header')
    
      
     
    
    
      <style>
        .dropdown-toggle::after {
        border: 0px;
        width: 10px;
        height: 10px;
        border-right: 2px;
        border-bottom: 2px;
        border-color: #fff;
        border-style: solid;
        /* vertical-align: 0em; */
        /* transform: rotate(0deg) translate(0px, 0px); */
    }
    
    .sub-dropdown .dropdown-toggle::after {
        position: absolute;
        top: 19px;
        transform: rotate(313deg) translate(4px, -2px);
        height: 8px;
        width: 8px;
        right: 15px;
        /* border-color: #404040; */
    }
      .img1 {
        position: relative;
    }
    
    .img1-image {
        width: 100%;
        max-width: 1920px;
       
        display: block;
    }
    
    .img1-overlay {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5); /* Adjust the opacity as needed */
        pointer-events: none; /* Allows clicks to "fall through" to the image */
    }
    
    @media screen and (max-width: 430px) {
        .res {
            
            padding-right:-40px;
            
        }
        .re{
            
            margin-right:-40px;
            
        }
        .img1-image{
            width: 111%;
             height: 100%;
              object-fit: cover;
        }
        .img1-overlay{
            width: 111%;
        }
    
    .alig{
        margin-left:10px;
    }
    
    
    }
    @media screen and (max-width: 392px) {
        .res {
            
            padding-right:30px;
            
        }
        
    
    
    }
    </style>
    
    <div class="img1">
    @if(isset($content->banner))
        <img src="{{ url('/uploads') }}/{{ $content->banner }}" alt="Your Image" class="img1-image">
    @else 
        <img src="{{ url('/uploads') }}/{{ $subcontent->image }}" alt="Your Image" class="img1-image">
        @endif
        <div class="img1-overlay"></div>
    </div>
        <div class="container-fluid">
    
    
        <section class="featured-text no-blue-blur text-center pt-0">
            <div class="container-fluid">
                <div class="row align-items-center alig">
    
                    <div class="col-12 col-md-12 col-lg-12 featured-content alig">
                       
    
                                <h2 class="heading1" style="padding-top:20px;">@if(isset($content->title)){{ $content->title }}@else
                                {{ $subcontent->title }}
    @endif</h2>
    <h3 style="padding-top:;">@if(isset($content->loc)){{ $content->loc }}@endif</h3>
            <p class="" style="">@if(isset($content->short_description)){!! $content->short_description !!}@else
                                {{ $subcontent->description }}
    @endif</p></div>
    
    
                    </div>
                </div>
    
            </div>
        </section> 
            
    
             <!-- Cards -->
    
             <div class="container-fluid " style="justify-content: center; width: 80%;">
                <div class="row" >
                @foreach($blogList as $blogItem)
                <div class="col-md-4 " style="padding-bottom:10px;">
                     
                     <div class="card" style="width: 23rem;border:none;padding:25px;">
                       <img src="{{url('/uploads')}}/{{ $blogItem->thumbnail_image }}" class="card-img-top res" alt="..." style="width: 100%; height: 100%; object-fit: cover;">
                       <div class="card-body">
                         <h5 class="card-title">{{ $blogItem->title }}</h5>
                         <p class="card-text">{!! $blogItem->short_description !!}</p>
                         <a href="{{ route('event.details',['slug' => $blogItem->slug, 'id' => $blogItem->id]) }}" style="color: #6D6E71;">View Event Details &rarr;</a>
                       </div>
                     </div>
                                     </div>
                    @endforeach
                    
                </div>
                <!-- --------------------------------- -->
               
                
            </div>
    
    
    
    
    
    @include('layouts.eventfooter')
     </x-website-layout>