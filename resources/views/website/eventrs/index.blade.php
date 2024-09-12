<x-rs-website-layout>
    @include('layouts.rs.header')
  
    <section class="img1">
  @if(isset($content->banner))
      <img src="{{ url('/uploads') }}/{{ $content->banner }}" alt="Your Image" style="width: 100%; height: auto; max-width: 100vw;" >
   
  @else 
      <img src="{{ url('/uploads') }}/{{ $subcontent->image }}" alt="Your Image" style="width: 100%; height: auto; max-width: 100vw;" >
      @endif
      <div class="img1-overlay"></div>
  </section>
  
  <section>
     <div class="container-fluid">
     <h2 class="heading1" style="padding-top:50px; text-align:center">@if(isset($content->title_rs)){{ $content->title_rs }}@else
                              {{ $subcontent->title_rs }}
  @endif</h2>
  <h3 style="padding-top:;">@if(isset($content->locrs)){{ $content->locrs }}@endif</h3>
          <p class="" style="">@if(isset($content->short_description_rs)){!! $content->short_description_rs !!}@else
                              {{ $subcontent->description_rs }}
  @endif</p>
  </section>
  
  <section>
  <div class="container-fluid" style="justify-content: center;">
              <div class="row">
              @foreach($blogList as $blogItem)
              <div  class="col-md-6 col-sm-12 col-lg-4">
                   
                <div class="card " style="padding-bottom:50px;border:none; display: flex; flex-direction: column; height: 100%;">
                     <img src="{{url('/uploads')}}/{{ $blogItem->thumbnail_image }}" alt="..."
                     style = "height: 300px; object-fit: cover;">
                     <div class="card-body">
                     <div style="height: 150px;"style="flex-grow: 1;">
                       <h5 class="card-title" >{{ $blogItem->title_rs }}</h5>
                       <p class="card-text" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">{!! $blogItem->short_description_rs !!}</p>
                       </div>
  
                       <div style="padding-top: 10px;">
                       <a href="{{ route('eventrs.details',['slug' => $blogItem->slug, 'id' => $blogItem->id]) }}" style="color: #6D6E71">
                       &rarr; عرض تفاصيل الحدث </a>
                       </div>
                     </div>
                   </div>
                </div>
                  @endforeach
                  
              </div>
  </section>
  
  
  
  
  
    @include('layouts.rs.footer')
  </x-rs-website-layout>