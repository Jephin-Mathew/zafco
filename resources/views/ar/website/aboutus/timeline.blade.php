
    <section class="about-timeline">
        <div class="year-wraps">
            <div class="timeline-carousel-years">
            @foreach($milestoneList as $milestoneItem)
                <div class="year-item">{{ $milestoneItem->title_ar }}</div>
                @endforeach
            </div>
        </div>
        <div class="timeline-carousel">
          @foreach($milestoneList as $milestoneItem)
            <aside class="timeline-item" style="background-image: url({{url('/uploads')}}/{{ $milestoneItem->image_ar }});">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-4 col-lg-5">
                            <div class="timeline-year">
                                 {{-- <span>{{ $milestoneItem->title }}</span>  --}}
                            </div>
                        </div>
                        <div class="col-12 col-md-8 col-lg-7 timeline-caption-wrap">
                            <div class="timeline-caption"style="margin-right:350px;">
                                <div class="timeline-animation">
                                    <h3>{{ $milestoneItem->short_description_ar }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
               
             @endforeach
              
        </div>
    </section>
