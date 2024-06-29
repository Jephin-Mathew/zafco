<section>

   
   <form method="POST" action="{{ route('admin.brand.store') }}" enctype="multipart/form-data">
                @csrf
                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full slug-helper" type="text" name="title" autofocus value="{{ old('title') }}"/>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <!-- <div class="mt-4">
    <x-input-label for="keywords" :value="__('Keywords')" />
    <x-text-input id="keywords" class="block mt-1 w-full" type="text" name="keywords" value="{{ old('keywords', $brand->keywords ?? '') }}" />
    <x-input-error :messages="$errors->get('keywords')" class="mt-2" />
</div> -->
                
                  <div class="mt-4">
                    <x-input-label for="slug" :value="__('Slug')" />
                    <x-text-input id="slug" class="block mt-1 w-full slug-wrapper" type="text" name="slug" autofocus value="{{ old('slug') }}"/>
                    <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="title_ar" :value="__('Title (AR)')" />
                    <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" autofocus value="{{ old('title_ar') }}"/>
                    <x-input-error :messages="$errors->get('title_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="title_rs" :value="__('Title (RS)')" />
                    <x-text-input id="title_rs" class="block mt-1 w-full" type="text" name="title_rs" autofocus value="{{ old('title_rs') }}"/>
                    <x-input-error :messages="$errors->get('title_rs')" class="mt-2" />
                </div>


                <div class="mt-4">
                    <x-input-label for="short_description" :value="__('Short Description')" />
                    <x-text-area  name="short_description" id="short_description" value="{!! old('short_description') !!}"/>
                    <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="short_description_ar" :value="__('Short Description Ar')" />
                    <x-text-area name="short_description_ar" id="short_description_ar" value="{!! old('short_description_ar') !!}"/>
                    <x-input-error :messages="$errors->get('short_description_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="short_description_rs" :value="__('Short Description Rs')" />
                    <x-text-area name="short_description_rs" id="short_description_rs" value="{!! old('short_description_rs') !!}"/>
                    <x-input-error :messages="$errors->get('short_description_rs')" class="mt-2" />
                </div>

  				<div class="mt-4">
                    <x-input-label for="image" :value="__('Image')" />
                    <x-file-input name="image" id="image" />
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="image_ar" :value="__('Image Ar')" />
                    <x-file-input name="image_ar" id="image_ar" />
                    <x-input-error :messages="$errors->get('image_ar')" class="mt-2" />
                </div>
                  <div class="mt-4">
                    <x-input-label for="image_rs" :value="__('Image Rs')" />
                    <x-file-input name="image_rs" id="image_rs" />
                    <x-input-error :messages="$errors->get('image_rs')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="banner" :value="__('Banner')" />
                    <x-file-input name="banner" id="banner" />
                    <x-input-error :messages="$errors->get('banner')" class="mt-2" />
                </div>

				<div class="mt-4">
                    <x-input-label for="banner_ar" :value="__('Banner AR')" />
                    <x-file-input name="banner_ar" id="banner_ar" />
                    <x-input-error :messages="$errors->get('banner_ar')" class="mt-2" />
                </div>
				<div class="mt-4">
                    <x-input-label for="banner_rs" :value="__('Banner RS')" />
                    <x-file-input name="banner_rs" id="banner_rs" />
                    <x-input-error :messages="$errors->get('banner_rs')" class="mt-2" />
                </div>

                
                
                
                <div class="mt-4">
                    <x-input-label for="banner_two" :value="__('Banner Two')" />
                    <x-file-input name="banner_two" id="banner_two" />
                    <x-input-error :messages="$errors->get('banner_two')" class="mt-2" />
                </div>

				<div class="mt-4">
                    <x-input-label for="banner_two_ar" :value="__('Banner Ar Two')" />
                    <x-file-input name="banner_two_ar" id="banner_two_ar" />
                    <x-input-error :messages="$errors->get('banner_two_ar')" class="mt-2" />
                </div>
                    <x-input-label for="banner_two_rs" :value="__('Banner Rs Two')" />
                    <x-file-input name="banner_two_rs" id="banner_two_rs" />
                    <x-input-error :messages="$errors->get('banner_two_rs')" class="mt-2" />
                </div>
                
                  
                  
                <div class="mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <x-text-area  name="description" id="description" value="{!! old('description') !!}"/>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="description_ar" :value="__('Description Ar')" />
                    <x-text-area name="description_ar" id="description_ar" value="{!! old('description_ar') !!}"/>
                    <x-input-error :messages="$errors->get('description_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="description_rs" :value="__('Description Rs')" />
                    <x-text-area name="description_rs" id="description_rs" value="{!! old('description_rs') !!}"/>
                    <x-input-error :messages="$errors->get('description_rs')" class="mt-2" />
                </div>
                
                
                      
                 <div class="mt-4">
                    <x-input-label for="highlight_one_title" :value="__('Highlight One Title')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_one_title" id="highlight_one_title" value="{{ old('highlight_one_title') }}"/>
                    <x-input-error :messages="$errors->get('highlight_one_title')" class="mt-2" />
                </div>
                
                
                
                <div class="mt-4">
                    <x-input-label for="highlight_one_title_ar" :value="__('Highlight One Title Ar')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_one_title_ar" id="highlight_one_title_ar" value="{{ old('highlight_one_title_ar') }}"/>
                    <x-input-error :messages="$errors->get('highlight_one_title_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="highlight_one_title_rs" :value="__('Highlight One Title Rs')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_one_title_rs" id="highlight_one_title_rs" value="{{ old('highlight_one_title_rs') }}"/>
                    <x-input-error :messages="$errors->get('highlight_one_title_rs')" class="mt-2" />
                </div>
                
                
                  <div class="mt-4">
                    <x-input-label for="highlight_one" :value="__('Highlight One')" />
                    <x-text-area name="highlight_one" id="highlight_one" value="{{ old('highlight_one') }}"/>
                    <x-input-error :messages="$errors->get('highlight_one')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="highlight_one_ar" :value="__('Highlight One Ar')" />
                    <x-text-area name="highlight_one_ar" id="highlight_one_ar" value="{{ old('highlight_one_ar') }}"/>
                    <x-input-error :messages="$errors->get('highlight_one_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="highlight_one_rs" :value="__('Highlight One Rs')" />
                    <x-text-area name="highlight_one_rs" id="highlight_one_rs" value="{{ old('highlight_one_rs') }}"/>
                    <x-input-error :messages="$errors->get('highlight_one_rs')" class="mt-2" />
                </div>
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                 <div class="mt-4">
                    <x-input-label for="highlight_two_title" :value="__('Highlight Two Title')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_two_title" id="highlight_two_title" value="{{ old('highlight_two_title') }}"/>
                    <x-input-error :messages="$errors->get('highlight_two_title')" class="mt-2" />
                </div>
                
                
                
                <div class="mt-4">
                    <x-input-label for="highlight_two_title_ar" :value="__('Highlight Two Title Ar')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_two_title_ar" id="highlight_two_title_ar" value="{{ old('highlight_two_title_ar') }}"/>
                    <x-input-error :messages="$errors->get('highlight_two_title_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="highlight_two_title_rs" :value="__('Highlight Two Title Rs')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_two_title_ar" id="highlight_two_title_rs" value="{{ old('highlight_two_title_rs') }}"/>
                    <x-input-error :messages="$errors->get('highlight_two_title_rs')" class="mt-2" />
                </div>
                
                
                  <div class="mt-4">
                    <x-input-label for="highlight_two" :value="__('Highlight Two')" />
                    <x-text-area name="highlight_two" id="highlight_two" value="{{ old('highlight_two') }}"/>
                    <x-input-error :messages="$errors->get('highlight_two')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="highlight_two_ar" :value="__('Highlight Two  Ar')" />
                    <x-text-area name="highlight_two_ar" id="highlight_two_ar" value="{{ old('highlight_two_ar') }}"/>
                    <x-input-error :messages="$errors->get('highlight_two_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="highlight_two_rs" :value="__('Highlight Two  Rs')" />
                    <x-text-area name="highlight_two_rs" id="highlight_two_rs" value="{{ old('highlight_two_rs') }}"/>
                    <x-input-error :messages="$errors->get('highlight_two_rs')" class="mt-2" />
                </div>
                
                 <div class="mt-4">
                    <x-input-label for="highlight_three_title" :value="__('Highlight Three Title')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_three_title" id="highlight_three_title" value="{{ old('highlight_three_title') }}"/>
                    <x-input-error :messages="$errors->get('highlight_three_title')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="highlight_three_title_ar" :value="__('Highlight Three Title Ar')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_three_title_ar" id="highlight_three_title_ar" value="{{ old('highlight_two_title_ar') }}"/>
                    <x-input-error :messages="$errors->get('highlight_three_title_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="highlight_three_title_rs" :value="__('Highlight Three Title Rs')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_three_title_rs" id="highlight_three_title_rs" value="{{ old('highlight_two_title_rs') }}"/>
                    <x-input-error :messages="$errors->get('highlight_three_title_rs')" class="mt-2" />
                </div>
                
                
                  <div class="mt-4">
                    <x-input-label for="highlight_three" :value="__('Highlight Three')" />
                    <x-text-area name="highlight_three" id="highlight_three" value="{{ old('highlight_three') }}"/>
                    <x-input-error :messages="$errors->get('highlight_three')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="highlight_three_ar" :value="__('Highlight Three  Ar')" />
                    <x-text-area name="highlight_three_ar" id="highlight_three_ar" value="{{ old('highlight_three_ar') }}"/>
                    <x-input-error :messages="$errors->get('highlight_three_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="highlight_three_rs" :value="__('Highlight Three  Rs')" />
                    <x-text-area name="highlight_three_rs" id="highlight_three_rs" value="{{ old('highlight_three_rs') }}"/>
                    <x-input-error :messages="$errors->get('highlight_three_rs')" class="mt-2" />
                </div>
                
                
                
                
                   
                 <div class="mt-4">
                    <x-input-label for="highlight_four_title" :value="__('Highlight Four Title')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_four_title" id="highlight_four_title" value="{{ old('highlight_four_title') }}"/>
                    <x-input-error :messages="$errors->get('highlight_four_title')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="highlight_four_title_ar" :value="__('Highlight Four Title Ar')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_four_title_ar" id="highlight_four_title_ar" value="{{ old('highlight_four_title_ar') }}"/>
                    <x-input-error :messages="$errors->get('highlight_four_title_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="highlight_four_title_rs" :value="__('Highlight Four Title Rs')" />
                    <x-text-input class="block mt-1 w-full" name="highlight_four_title_rs" id="highlight_four_title_rs" value="{{ old('highlight_four_title_rs') }}"/>
                    <x-input-error :messages="$errors->get('highlight_four_title_rs')" class="mt-2" />
                </div>
                
                
                  <div class="mt-4">
                    <x-input-label for="highlight_four" :value="__('Highlight Four')" />
                    <x-text-area name="highlight_four" id="highlight_four" value="{{ old('highlight_four') }}"/>
                    <x-input-error :messages="$errors->get('highlight_four')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="highlight_four_ar" :value="__('Highlight Four Ar')" />
                    <x-text-area name="highlight_four_ar" id="highlight_four_ar" value="{{ old('highlight_four_ar') }}"/>
                    <x-input-error :messages="$errors->get('highlight_four_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="highlight_four_rs" :value="__('Highlight Four Rs')" />
                    <x-text-area name="highlight_four_rs" id="highlight_four_rs" value="{{ old('highlight_four_rs') }}"/>
                    <x-input-error :messages="$errors->get('highlight_four_rs')" class="mt-2" />
                </div>
                
                
                 <div class="mt-4">
                    <x-input-label for="site_url" :value="__('Site URL')" />
                    <x-text-input id="site_url" class="block mt-1 w-full" type="text" name="site_url" autofocus value="{{ old('site_url') }}"/>
                    <x-input-error :messages="$errors->get('site_url')" class="mt-2" />
                </div>
                
                
                 <div class="mt-4">
                    <x-input-label for="priority" :value="__('Priority')" />
                    <x-text-input id="priority" class="block mt-1 w-full" type="text" name="priority" autofocus value="{{ old('priority') }}"/>
                    <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <label for="status" >Publish</label>
                    <input id="status" class="block mt-1" type="checkbox" name="status" @if(old('status')) checked ="checked" @endif autofocus />
                </div>
                
                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="ml-3">
                        Create
                    </x-primary-button>
                </div>
            </form>
            
</section>
