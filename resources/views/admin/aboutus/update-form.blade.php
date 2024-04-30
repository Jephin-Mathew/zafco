<section>

   
   <form method="POST" action="{{ route('admin.aboutus.store', $data->id) }}" enctype="multipart/form-data">
                @csrf
                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full slug-helper" type="text" name="title" autofocus value="{{ $data->title }}"/>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="title_ar" :value="__('Title (AR)')" />
                    <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" autofocus value="{{ $data->title_ar }}"/>
                    <x-input-error :messages="$errors->get('title_ar')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="short_description" :value="__('Short Description')" />
                    <x-text-area name="short_description" id="short_description" value="{!! $data->short_description !!}"/>
                    <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="short_description_ar" :value="__('Short Description Ar')" />
                    <x-text-area placeholder="Add description" name="short_description_ar" id="short_description_ar" value="{!! $data->short_description_ar !!}"/>
                    <x-input-error :messages="$errors->get('short_description_ar')" class="mt-2" />
                </div>

  <div class="mt-4">
                    <x-input-label for="image" :value="__('Image')" />
                    <x-file-input name="image" id="image" />
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    
                     @if(!empty($data->image))
                    <img src='{{url("/uploads")}}/{{ $data->image}}' width="150px" height="150px">
                    @endif
                    
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="image_ar" :value="__('Image Ar')" />
                    <x-file-input name="image_ar" id="image_ar" />
                    <x-input-error :messages="$errors->get('image_ar')" class="mt-2" />
                    
                    @if(!empty($data->thumbnail_image_ar))
                    <img src='{{url("/uploads")}}/{{ $data->image_ar}}' width="150px" height="150px">
                    @endif
                    
                </div>
                
                <div class="mt-4">
                    <x-input-label for="image_two" :value="__('Image Two')" />
                    <x-file-input name="image_two" id="banner" />
                    <x-input-error :messages="$errors->get('image_two')" class="mt-2" />
                    
                    @if(!empty($data->image_two))
                    <img src='{{url("/uploads")}}/{{ $data->image_two }}' width="150px" height="150px">
                    @endif
                    
                </div>

				<div class="mt-4">
                    <x-input-label for="image_two_ar" :value="__('Image Two AR')" />
                    <x-file-input name="image_two_ar" id="image_two_ar" />
                    <x-input-error :messages="$errors->get('image_two_ar')" class="mt-2" />
                    
                    @if(!empty($data->image_two_ar))
                    <img src='{{url("/uploads")}}/{{ $data->image_two_ar}}' width="150px" height="150px">
                    @endif
                </div>

                
                <div class="mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <x-text-area name="description" id="description" value="{!! $data->description !!}"/>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="description_ar" :value="__('Description Ar')" />
                    <x-text-area name="description_ar" id="description_ar" value="{!! $data->description_ar !!}"/>
                    <x-input-error :messages="$errors->get('description_ar')" class="mt-2" />
                </div>
                
                
                
                 <div class="mt-4">
                    <x-input-label for="description_one" :value="__('Description One')" />
                    <x-text-area name="description_one" id="description_one" value="{!! $data->description_one !!}"/>
                    <x-input-error :messages="$errors->get('description_one')" class="mt-2" />
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="description_one_ar" :value="__('Description One Ar')" />
                    <x-text-area name="description_one_ar" id="description_one_ar" value="{!! $data->description_one_ar !!}"/>
                    <x-input-error :messages="$errors->get('description_one_ar')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="description_two" :value="__('Description Two')" />
                    <x-text-area name="description_two" id="description_two" value="{!! $data->description_two !!}"/>
                    <x-input-error :messages="$errors->get('description_two')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="description_two_ar" :value="__('Description Two AR')" />
                    <x-text-area name="description_two_ar" id="description_two_ar" value="{!! $data->description_two_ar !!}"/>
                    <x-input-error :messages="$errors->get('description_two_ar')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="description_three" :value="__('Description Three')" />
                    <x-text-area name="description_three" id="description_three" value="{!! $data->description_three !!}"/>
                    <x-input-error :messages="$errors->get('description_three')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="description_three_ar" :value="__('Description Three AR')" />
                    <x-text-area name="description_three_ar" id="description_three_ar" value="{!! $data->description_three_ar !!}"/>
                    <x-input-error :messages="$errors->get('description_three_ar')" class="mt-2" />
                </div>
               
                

                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="ml-3">
                        Update
                    </x-primary-button>
                </div>
            </form>
            
</section>
