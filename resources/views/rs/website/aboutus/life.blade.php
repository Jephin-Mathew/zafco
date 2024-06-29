
    <x-rs-website-layout>
      @include('layouts.rs.header')
      
           <section class="inner-banner-imgonly" style="background-repeat: no-repeat;background-position: center center;background-size: cover;background-image: url({{url('/images')}}/life.jpg);">
        </section>
     
     
        <section class="inner-banner banner-no-image">
            <div class="banner-caption">
                <h1 class="wow fadeInDown">{{ $titleContent->title_rs }}</h1>
                <h1 class="text-gradiant">الحياة في زافكو </h1>
            </div>
        </section>
    
        <section class="featured-text no-blue-blur text-center py-5">
            <div class="container-fluid">
                <div class="row justify-content-md-center">
    
                    <div class="col-12 col-md-9 col-lg-9 featured-content">
                        {!! $titleContent->description_rs !!}
                    </div>
                </div>
    
            </div>
        </section>
        <section class="peopleandcareer career-boxes">
            <div class="container-fluid">
                <div class="row align-items-end">
                    <aside class="col-12 col-lg-4 f-box f-box-1">
                        <figure><img src="/images/cari-1.jpg"></figure>
                        <div class="cari-boxes-wrap">
                            <div class="blue-text-box">
                                <span class="fs-3">400+</span>
                                <h5>مهني</h5>
                            </div>
                            <div class="blue-text-box">
                                <span class="fs-3">140+</span>
                                <h5>دولة</h5>
                            </div>
                        </div>
                    </aside>
                    <aside class="col-12 col-lg-4 f-box f-box-2">
                        <figure><img src="/images/cari-2.jpg"></figure>
                        <div class="cari-boxes-wrap half">
                            <figure class="mb-0"><img src="/images/cari-5.jpg"></figure>
                            <div class="colms">
                                <div class="blue-text-box">
                                    <span class="fs-3">15+</span>
                                    <h5>علامة تجارية</h5>
                                </div>
                                <div class="blue-text-box">
                                    <span class="fs-3">9</span>
                                    <h5>مستودعات ومصانع
    </h5>
                                </div>
                            </div>
                        </div>
                    </aside>
                    <aside class="col-12 col-lg-4 f-box f-box-3">
                        <div class="cari-boxes-wrap half">
                            <figure class="mb-0"><img src="/images/cari-3.jpg"></figure>
    
                            <div class="blue-text-box">
                                <span class="fs-3">8</span>
                                <h5> مكاتب حول العالم</h5>
                            </div>
                        </div>
                        <figure><img src="/images/cari-4.jpg"></figure>
                    </aside>
                </div>
            </div>
            <div class="container work-freedom">
                <div class="row">
                    <div class="col-12 col-sm text-center freedom-box">
                        <h4 class="text-blue m-0">{{ $highlightWorkFreedomContent->title_ar }}</h4>
                        <p class="text-black">
                        {!! $highlightWorkFreedomContent->description_rs !!}
                        </p>
                    </div>
                    <div class="col-12 col-sm text-center freedom-box">
                        <h4 class="text-blue m-0">{!! $highlightPaidHighlightContent->title_rs!!}</h4>
                        <p class="text-black">{!! $highlightPaidHighlightContent->description_rs !!}</p>
                    </div>
                    <div class="col-12 col-sm text-center freedom-box">
                        <h4 class="text-blue m-0">{!! $highlightChallenginContent->title_rs !!}</h4>
                        <p class="text-black">
                        {!! $highlightChallenginContent->description_rs !!}
                        </p>
                    </div>
                </div>
            </div>
        </section>
    <!--
    {{-- @if (count($jobOpenings) > 0)
        <section class="currentOpenings">
            <div class="container-sm">
                <div class="title-wrap">
                    <h3>Our Current Openings </h3>
                </div>
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    @foreach($jobOpenings as $item)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapse{{ $item->id }}" aria-expanded="false" aria-controls="flush-collapse{{$item->id}}">
                                <span class="h5 text-uppercase">{{ $item->title_rs }}</span>
                                {!! $item->sub_title_rs !!}
                            </button>
                        </h2>
                        <div id="flush-collapse{{$item->id}}" class="accordion-collapse collapse" aria-labelledby="flush-heading{{$item->id}}"
                            data-bs-parent="#flush-heading{{$item->id}}">
                            <div class="accordion-body">
                               {!! $item->short_description_rs !!}
                               
                               <br><br>
                               <a href="{{ route('rs.job-opening.details', $item->slug) }}" class="btn btn-primary">
                                   <span>Read More</span>
                               </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                     
                </div>
            </div>
        </section>
        @endif --}}
    -->
     @include('layouts.rs.footer')
    </x-rs-website-layout>