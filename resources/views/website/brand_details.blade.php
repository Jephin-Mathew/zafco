@if ($brandDetails->slug === 'pirelli')
    @include('meta.pirelli_meta')

@elseif ($brandDetails->slug === 'armstrong')
    @include('meta.armstrong_tyre_meta')
@elseif ($brandDetails->slug === 'kumho')
    @include('meta.kumho_meta')
@elseif ($brandDetails->slug === 'roadstone')
    @include('meta.roadstone_meta')
@elseif ($brandDetails->slug === 'otani')
    @include('meta.otani_meta')
@elseif ($brandDetails->slug === 'gazelle')
    @include('meta.gazelle_meta')
@elseif ($brandDetails->slug === 'michelin')
    @include('meta.michelin_meta')    
@elseif ($brandDetails->slug === 'toyo-tires')
    @include('meta.toyo_meta')    
@elseif ($brandDetails->slug === 'nitto')
    @include('meta.nitto_meta')    
@elseif ($brandDetails->slug === 'hankook')
    @include('meta.hankook_meta')    
@elseif ($brandDetails->slug === 'doublecoin')
    @include('meta.doublecoin_meta')    
@elseif ($brandDetails->slug === 'accelera')
    @include('meta.accelera_meta')    
@elseif ($brandDetails->slug === 'forceum')
    @include('meta.forceum_meta')    
@elseif ($brandDetails->slug === 'zeetex')
    @include('meta.zeetex_common_meta')    
    
    @endif




<x-website-layout>
  @include('layouts.header')
  
   
   
   
    <section class="inner-banner-imgonly" style="background-repeat: no-repeat;background-position: center center;background-size: cover;background-image: url({{url('/uploads')}}/{{ $brandDetails->banner }});">
    </section>

    <section class="featured-text">
        <div class="container text-center ">

            <div class="featured-content">
            	<img src="{{url('/uploads')}}/{{ $brandDetails->image }}" class="img-fluid mb-5">
               {!! $brandDetails->short_description !!}
            </div>
        </div>
    </section>



    <section class="pro-det-numbers" style="background-image: url({{url('/uploads')}}/{{ $brandDetails->banner_two }});">
        <div class="container-fluid">
            <div class="row" style="
    display: flex;
    justify-content: center;
">
                <aside class="col-12 mt-4 mt-xl-0  col-md-6 col-xl-4 abt-num-box">
                    <div class="numb-box">
                        <div class="num-caption">
                            <h3 class="mb-0">{{ $brandDetails->highlight_one_title }}</h3>
                            <span class="counter">{{ $brandDetails->highlight_one }}</span>
                        </div>
                    </div>
                </aside>
                <aside class="col-12 mt-4 mt-xl-0 col-md-6 col-xl-4 abt-num-box">
                    <div class="numb-box">
                        <div class="num-caption">
                            <h3 class="mb-0">{{ $brandDetails->highlight_two_title }}</h3>
                            <span class="counter">{{ $brandDetails->highlight_two }}</span>
                        </div>
                    </div>
                </aside>
                <!-- <aside class="col-12 mt-4 mt-xl-0  col-md-6 col-xl-3 abt-num-box">
                    <div class="numb-box">
                        <div class="num-caption">
                            <h3 class="mb-0">{{ $brandDetails->highlight_three_title }}</h3>
                            <span class="counter">{{ $brandDetails->highlight_three }}</span>
                        </div>
                    </div>
                </aside>
                <aside class="col-12 mt-4  mt-xl-0  col-md-6 col-xl-3 abt-num-box">
                    <div class="numb-box">
                        <div class="num-caption">
                            <h3 class="mb-0">{{ $brandDetails->highlight_four_title }}</h3>
                            <span class="counter">{{ $brandDetails->highlight_four }}</span>
                        </div>
                    </div>
                </aside> -->
            </div>
        </div>
    </section>
   <!-- <section class="faq-main">-->
        <div class="container-fluid">
            <div class="row">
                <aside class="col-12 col-md-12 col-lg-12 text-start mt-5 mb-5 pt-4">
                    {!! $brandDetails->description !!}

                </aside>
            </div>
            
            <div class="row text-center">
                    <aside class="col-12 col-xl-6">
                        <a href="{{ $brandDetails->site_url }}" target="_blank" class="btn btn-primary col-12 col-xl-12 pe-5 px-5 mb-2"><span>Visit Site	</span></a>
                   </aside>

                    <!-- ----------Download catalouge button --------- -->
                   
                   <?php if(!empty($brandCatalogue)){?>
                    <aside class="col-12 col-xl-6">
                    
                     <!-- <a href="{{ route('support.catalogue') }}"  class="btn btn-primary pe-5 px-5 col-12 col-xl-12"><span>Download Catalogue</span></a> -->
                    
                    </aside>
                    <?php }?>
                    
                   </div> 
        </div>
    <!-- </section>--> 
     


    <section class="faq-main">
        <div class="container-fluid">
            <div class="row">
            @if (count($faqList) > 0)
                <div class="title-wrap">
                    <h3 class="subtitle">Ask your queries</h3>
                    <h2 class="mb-5">FAQ </h2>
                </div>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="accordion accordion-flush" id="accordionFlushExample">
                        
                        @foreach($faqList as $faqItem)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapseOne" aria-expanded="false"
                                    aria-controls="flush-collapseOne">
                                    <p class="fs-5 text-black">
                                    {{ $faqItem->question }}
                                    </p>
                                </button>
                            </h2>
                            <div id="flush-collapseOne" class="accordion-collapse collapse"
                                aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <p class="text-start">{{ $faqItem->answer }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                         
                         
                    </div>
                </div>
                 @endif 
               
            </div>
        </div>
    </section>
    @include('layouts.footer')
   
   
</x-website-layout>


