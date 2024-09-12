<x-website-layout>
  @include('layouts.header')

<section>
<div>
@if(isset($content->banner))
    <img src="{{ url('/uploads') }}/{{ $content->banner }}" alt="Your Image" style="width: 100%; height: auto; max-width: 100vw;" >
 
@else 
    <img src="{{ url('/uploads') }}/{{ $subcontent->image }}" alt="Your Image" style="width: 100%; height: auto; max-width: 100vw;" >
    @endif
    <div class="img1-overlay"></div>
</div>
</section>



<section>
   <div class="container-fluid">
   <h2 class="heading1" style="padding-top:50px;  text-align:center">@if(isset($content->title)){{ $content->title }}@else
                            {{ $subcontent->title }}
@endif</h2>
<h3 style="padding-top:;">@if(isset($content->loc)){{ $content->loc }}@endif</h3>
        <p class="" style="">@if(isset($content->short_description)){!! $content->short_description !!}@else
                            {{ $subcontent->description }}
@endif</p>
</section>
<section>
   <div class="container-fluid">
   <h2 class="heading1" style="padding-top:50px;  text-align:center">@if(isset($content->title_rs)){{ $content->title_rs }}@else
                            {{ $subcontent->title_rs }}
@endif</h2>
<h3 style="padding-top:;">@if(isset($content->loc_rs)){{ $content->loc_rs }}@endif</h3>
        <p class="" style="">@if(isset($content->short_description_rs)){!! $content->short_description_rs !!}@else
                            {{ $subcontent->description_rs }}
@endif</p>
</section>
{{-- ---------cards--------- --}}


<section>
  <div class="container-fluid  " style="justify-content: center;">
            <div class="row" >
              @foreach($blogList as $blogItem)
              <div class="col-md-6 col-sm-12 col-lg-4">
                   
                   <div class="card " style="padding-bottom:50px;border:none; display: flex; flex-direction: column; height: 100%;">
                     <img src="{{url('/uploads')}}/{{ $blogItem->thumbnail_image }}" alt="..."
                     style = "height: 300px; object-fit: cover;">
                     <div class="card-body">
                     <div style="height: 150px;"style="flex-grow: 1;">
                       <h5 class="card-title">{{ $blogItem->title }}</h5>
                       <p class="card-text" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">{!! $blogItem->short_description !!}</p>
                       </div>
                       
                       <div style="padding-top: 10px;">
                       <a href="{{ route('event.details',['slug' => $blogItem->slug, 'id' => $blogItem->id]) }}" style="color: #6D6E71;">View Event Details &rarr;</a>
                      </div>
                     </div>
                   </div>
                 </div>
                  @endforeach
                  
              </div>
  </section>



  @include('layouts.footer')
</x-website-layout>