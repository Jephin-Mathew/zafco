<section>

   
   <form method="POST" action="{{ route('admin.product.update', $data->id) }}" enctype="multipart/form-data">
                @csrf


  <!-- <div class="mt-4">
    <label for ="brand_id">Brand</label>
                <select  class="form-control" name="brand_id" id = "brand_id">
    <option value="" selected>Select any brand</option>
    @foreach ($brandList as $key => $val)
       @if ($data->brand_id == $key)
      <option value="{{ $key }}" selected>{{ $val }}</option>
        @else
              <option value="{{ $key }}">{{ $val }}</option>
        @endif
    @endforeach
    </select>
   
    @error('brand_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
     
    </div> -->
    
                    <div class="mt-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full slug-helper" type="text" name="title" autofocus value="{{ $data->title }}"/>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                
                 <div class="mt-4">
                    <x-input-label for="slug" :value="__('Slug')" />
                    <x-text-input id="slug" class="block mt-1 w-full slug-wrapper" type="text" name="slug" autofocus value="{{ $data->slug }}"/>
                    <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="title_ar" :value="__('Title (AR)')" />
                    <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" autofocus value="{{ $data->title_ar }}"/>
                    <x-input-error :messages="$errors->get('title_ar')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="title_rs" :value="__('Title (RS)')" />
                    <x-text-input id="title_rs" class="block mt-1 w-full" type="text" name="title_rs" autofocus value="{{ $data->title_rs }}"/>
                    <x-input-error :messages="$errors->get('title_rs')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="short_description" :value="__('Short Description')" />
                    <x-text-area name="short_description" id="short_description" value="{!! $data->short_description !!}"/>
                    <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="short_description_ar" :value="__('Short Description Ar')" />
                    <x-text-area name="short_description_ar" id="short_description_ar" value="{!! $data->short_description_ar !!}"/>
                    <x-input-error :messages="$errors->get('short_description_ar')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="short_description_rs" :value="__('Short Description Rs')" />
                    <x-text-area name="short_description_rs" id="short_description_rs" value="{!! $data->short_description_rs !!}"/>
                    <x-input-error :messages="$errors->get('short_description_rs')" class="mt-2" />
                </div>

 <div class="mt-4">
                    <x-input-label for="home_background_image" :value="__('Home background image')" />
                    <x-file-input name="home_background_image" id="home_background_image" />
                    <x-input-error :messages="$errors->get('home_background_image')" class="mt-2" />
                    
                     @if(!empty($data->home_background_image))
                    <img src='{{url("/uploads")}}/{{ $data->home_background_image }}' width="150px" height="150px">
                    @endif
                    
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="home_background_image_ar" :value="__('Home Background Image Ar')" />
                    <x-file-input name="home_background_image_ar" id="home_background_image_ar" />
                    <x-input-error :messages="$errors->get('home_background_image_ar')" class="mt-2" />
                    
                    @if(!empty($data->home_background_image_ar))
                    <img src='{{url("/uploads")}}/{{ $data->home_background_image_ar}}' width="150px" height="150px">
                    @endif
                    
                </div>
                  <div class="mt-4">
                    <x-input-label for="home_background_image_rs" :value="__('Home Background Image Rs')" />
                    <x-file-input name="home_background_image_rs" id="home_background_image_rs" />
                    <x-input-error :messages="$errors->get('home_background_image_rs')" class="mt-2" />
                    
                    @if(!empty($data->home_background_image_rs))
                    <img src='{{url("/uploads")}}/{{ $data->home_background_image_rs}}' width="150px" height="150px">
                    @endif
                    
                </div>
          


  
                <div class="mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <x-text-area name="description" id="description" value="{!! $data->description !!}"/>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

  
                <div class="mt-4">
                    <x-input-label for="description_ar" :value="__('Description Ar')" />
                    <x-text-area name="description_ar" id="description_ar" value="{!! $data->short_description_ar !!}"/>
                    <x-input-error :messages="$errors->get('description_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="description_rs" :value="__('Description Rs')" />
                    <x-text-area name="description_rs" id="description_rs" value="{!! $data->short_description_rs !!}"/>
                    <x-input-error :messages="$errors->get('description_rs')" class="mt-2" />
                </div>


  <div class="mt-4">
                    <x-input-label for="image" :value="__('Image')" />
                    <x-file-input name="image" id="image" />
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    
                     @if(!empty($data->image))
                    <img src='{{url("/uploads")}}/{{ $data->image }}' width="150px" height="150px">
                    @endif
                    
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="image_ar" :value="__('Image Ar')" />
                    <x-file-input name="image_ar" id="image_ar" />
                    <x-input-error :messages="$errors->get('image_ar')" class="mt-2" />
                    
                    @if(!empty($data->image_ar))
                    <img src='{{url("/uploads")}}/{{ $data->image_ar}}' width="150px" height="150px">
                    @endif
                    
                </div>
                  <div class="mt-4">
                    <x-input-label for="image_rs" :value="__('Image Rs')" />
                    <x-file-input name="image_rs" id="image_rs" />
                    <x-input-error :messages="$errors->get('image_rs')" class="mt-2" />
                    
                    @if(!empty($data->image_rs))
                    <img src='{{url("/uploads")}}/{{ $data->image_rs}}' width="150px" height="150px">
                    @endif
                    
                </div>
                
                <div class="mt-4">
                    <x-input-label for="banner" :value="__('Banner')" />
                    <x-file-input name="banner" id="banner" />
                    <x-input-error :messages="$errors->get('banner')" class="mt-2" />
                    
                    @if(!empty($data->banner))
                    <img src='{{url("/uploads")}}/{{ $data->banner }}' width="150px" height="150px">
                    @endif
                    
                </div>

				<div class="mt-4">
                    <x-input-label for="banner_ar" :value="__('Banner AR')" />
                    <x-file-input name="banner_ar" id="banner_ar" />
                    <x-input-error :messages="$errors->get('banner_ar')" class="mt-2" />
                    
                    @if(!empty($data->banner_ar))
                    <img src='{{url("/uploads")}}/{{ $data->banner_ar }}' width="150px" height="150px">
                    @endif
                </div>

				<div class="mt-4">
                    <x-input-label for="banner_rs" :value="__('Banner RS')" />
                    <x-file-input name="banner_rs" id="banner_rs" />
                    <x-input-error :messages="$errors->get('banner_rs')" class="mt-2" />
                    
                    @if(!empty($data->banner_rs))
                    <img src='{{url("/uploads")}}/{{ $data->banner_rs }}' width="150px" height="150px">
                    @endif
                </div>

                
                <div class="mt-4">
                    <x-input-label for="banner_title" :value="__('Banner Title')" />
                    <x-text-area id="banner_title" class="block mt-1 w-full" type="text" name="banner_title" autofocus value="{!! $data->banner_title !!}"/>
                    <x-input-error :messages="$errors->get('banner_title')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="banner_title_ar" :value="__('Banner Title (AR)')" />
                    <x-text-area id="banner_title_ar" class="block mt-1 w-full" type="text" name="banner_title_ar" autofocus value="{!! $data->banner_title_ar !!}"/>
                    <x-input-error :messages="$errors->get('banner_title_ar')" class="mt-2" />
                </div>
                                    
                <div class="mt-4">
                    <x-input-label for="banner_title_rs" :value="__('Banner Title (RS)')" />
                    <x-text-area id="banner_title_rs" class="block mt-1 w-full" type="text" name="banner_title_rs" autofocus value="{!! $data->banner_title_rs !!}"/>
                    <x-input-error :messages="$errors->get('banner_title_rs')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="background_image" :value="__('Background Image')" />
                    <x-file-input name="background_image" id="background_image" />
                    <x-input-error :messages="$errors->get('background_image')" class="mt-2" />
                    
                    @if(!empty($data->background_image))
                    <img src='{{url("/uploads")}}/{{ $data->background_image }}' width="150px" height="150px">
                    @endif
                </div>
                
                 <div class="mt-4">
                    <x-input-label for="background_image_ar" :value="__('Background Image AR')" />
                    <x-file-input name="background_image_ar" id="background_image_ar" />
                    <x-input-error :messages="$errors->get('background_image_ar')" class="mt-2" />
                    
                    @if(!empty($data->background_image_ar))
                    <img src='{{url("/uploads")}}/{{ $data->background_image_ar }}' width="150px" height="150px">
                    @endif
                </div>
                
                 <div class="mt-4">
                    <x-input-label for="background_image_rs" :value="__('Background Image RS')" />
                    <x-file-input name="background_image_rs" id="background_image_rs" />
                    <x-input-error :messages="$errors->get('background_image_rs')" class="mt-2" />
                    
                    @if(!empty($data->background_image_rs))
                    <img src='{{url("/uploads")}}/{{ $data->background_image_rs }}' width="150px" height="150px">
                    @endif
                </div>
                
                
                
                  <div class="mt-4">
                    <x-input-label for="our_brand_description" :value="__('Our Brand Description')" />
                    <x-text-area name="our_brand_description" id="our_brand_description" value="{!! $data->our_brand_description !!}"/>
                    <x-input-error :messages="$errors->get('our_brand_description')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="our_brand_description_ar" :value="__('Our Brand Description AR')" />
                    <x-text-area name="our_brand_description_ar" id="our_brand_description_ar" value="{!! $data->our_brand_description_ar !!}"/>
                    <x-input-error :messages="$errors->get('our_brand_description_ar')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="our_brand_description_rs" :value="__('Our Brand Description RS')" />
                    <x-text-area name="our_brand_description_rs" id="our_brand_description_rs" value="{!! $data->our_brand_description_rs !!}"/>
                    <x-input-error :messages="$errors->get('our_brand_description_rs')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="partner_brand_description" :value="__('Partner Brand Description')" />
                    <x-text-area name="partner_brand_description" id="partner_brand_description" value="{!! $data->partner_brand_description !!}"/>
                    <x-input-error :messages="$errors->get('partner_brand_description')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="partner_brand_description_ar" :value="__('Partner Brand Description AR')" />
                    <x-text-area name="partner_brand_description_ar" id="partner_brand_description_ar" value="{!! $data->partner_brand_description_ar !!}"/>
                    <x-input-error :messages="$errors->get('partner_brand_description_ar')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="partner_brand_description_rs" :value="__('Partner Brand Description RS')" />
                    <x-text-area name="partner_brand_description_rs" id="partner_brand_description_rs" value="{!! $data->partner_brand_description_rs !!}"/>
                    <x-input-error :messages="$errors->get('partner_brand_description_rs')" class="mt-2" />
                </div>
                
                
                 <div class="mt-4">
                    <x-input-label for="priority" :value="__('Priority')" />
                    <x-text-input id="priority" class="block mt-1 w-full" type="text" name="priority" autofocus value="{{ $data->priority }}"/>
                    <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <label for="status" >Publish</label>
                    <input id="status" class="block mt-1" type="checkbox" name="status" @if($data->status) checked ="checked" @endif autofocus />
                </div>
                
               
                

                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="ml-3">
                        Update
                    </x-primary-button>
                </div>
            </form>
            
</section>
