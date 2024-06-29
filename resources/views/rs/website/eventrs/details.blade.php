<x-rs-website-layout>
    @include('layouts.rs.header')
    <style>
      .new{
          background-color: rgba(207, 207, 207, 0.8);
      }
  </style>
  <section>
  <div class="container-fluid"  class="vid" >
  
  
  @if(empty($blogDetails->youtubeurl))
  <div class="img1">
     <img src="{{ url('/uploads') }}/{{ $blogDetails->banner }}" alt="Custom Image" class="img1-image"style="width: 100%; height: 515px; margin-top: 80px;">
     <div class="img1-overlay"></div>
  </div>
  @else
  <iframe width="100%" height="515"  class="imgtop my-element" src="{{ $blogDetails->youtubeurl }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen style= "margin-top:80px" class="col-sm-12 col-md-12 col-lg-12"></iframe>
  @endif
  </div>
  </section>
  
  <section>
  <div class="container-fluid" style="text-align: center;" id="video">
  <br>
      
      
      <div class="blog-description">
          
      <h2> {{ $blogDetails->title_rs }}</h2>
      {!! $blogDetails->description_rs !!}
    <br>
  </section>
  
  <section>
  <div class="container-fluid" >
      <div class="row">
      @foreach($list as $image)
      <div class="col-sm-12 col-md-12 col-lg-6">
          <div class="card mb-4">
              <a href="{{ url('/uploads') }}/{{ $image->img }}" data-lightbox="image-1" data-title="Image {{ $loop->index+1 }}">
                  <img src="{{ url('/uploads') }}/{{ $image->img }}" alt="img" class="card-img-top gallery-img" style="width: 100%; height: 250px; object-fit: cover;">
              </a>
          </div>
      </div>
  @endforeach
  
      </div>
  </div>
  </section>
    @include('layouts.rs.footer')
  
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
  
  </x-rs-website-layout>