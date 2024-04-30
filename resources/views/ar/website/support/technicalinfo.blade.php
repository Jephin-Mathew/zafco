<x-ar-website-layout>
  @include('layouts.ar.header')


    <section class="inner-banner banner-no-image">
        <div class="banner-caption">
            <h1>{{ $content->title_ar }}</h1>
            {!! $content->description_ar !!}
        </div>
    </section>


    <section class="inner-content-area support-service">
        <div class="container-fluid text-center">
            <div class="title-wrap">
                <h2 class="wow fadeInUp text-black">Get Technical information</h2>
            </div>
        </div>
        <div class="container-sm text-center">
            <div class="form-group">
                <form action="">

                    <div class="row">
                        <div class="col-12 col-md-6 mb-4">
                            <input type="text" name ="country"  required class="form-control" placeholder="Type your Country here">
                        </div>
                        <div class="col-12 col-md-6 mb-4">
                            <select class="form-control form-select">
                                <option selected disabled>-- Select Products --</option>
                                @foreach($productList as $productItem)
                                <option value="{{$productItem->id}}">{{$productItem->title_ar}}</option>
                                @endforeach
                                <option>Product Two</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6 mb-4">
                            <select class="form-control form-select">
                                 <option selected disabled>-- Select Brand --</option>
                                @foreach($brandList as $brandItem)
                                <option value="{{ $brandItem->id}}">{{ $brandItem->title_ar}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6 mb-4">
                            <input type="email" name="email" class="form-control" placeholder="Type your Email here">
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-50"><span>Send</span></button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </section>


 @include('layouts.ar.footer')
 </x-ar-website-layout>
