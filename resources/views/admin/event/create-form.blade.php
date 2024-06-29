<section>
@if ($errors->has('error'))
    <div class="alert alert-danger">
        {{ $errors->first('error') }}
    </div>
@endif
@if (session('success'))
    <div class="col-sm-12">
        <div class="alert  alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    </div>
@endif

@if (session('error'))
    <div class="col-sm-12">
        <div class="alert  alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
        </div>
    </div>
@endif
   <form method="POST" action="{{ route('admin.event.store') }}" enctype="multipart/form-data">
                @csrf
                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full slug-helper" type="text" name="title" autofocus value="{{ old('title') }}"  required/>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="slug" :value="__('Slug')" />
                    <x-text-input id="slug" class="block mt-1 w-full slug-wrapper"  type="text" name="slug" autofocus value="{{ old('slug') }}"  required/>
                    <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="title_ar" :value="__('Title (AR)')" />
                    <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" autofocus value="{{ old('title_ar') }}"  />
                    <x-input-error :messages="$errors->get('title_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="title_rs" :value="__('Title (RS)')" />
                    <x-text-input id="title_rs" class="block mt-1 w-full" type="text" name="title_rs" autofocus value="{{ old('title_rs') }}"  />
                    <x-input-error :messages="$errors->get('title_rs')" class="mt-2" />
                </div>


                <div class="mt-4">
                    <x-input-label for="loc" :value="__('Loaction and time')" />
                    <x-text-input id="loc" class="block mt-1 w-full" type="text" name="loc" placeholder="Example: California Ave, Los Angeless CA 7:00 pm - 8:00 pm" autofocus value="{{ old('loc') }}" />
                    <x-input-error :messages="$errors->get('loc')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="locar" :value="__('Loaction and time Arabic')" />
                    <x-text-input id="locar" class="block mt-1 w-full" type="text" name="locar" placeholder="Example: California Ave, Los Angeless CA 7:00 pm - 8:00 pm" autofocus value="{{ old('locar') }}" />
                    <x-input-error :messages="$errors->get('locar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="locrs" :value="__('Loaction and time Russia')" />
                    <x-text-input id="locrs" class="block mt-1 w-full" type="text" name="locrs" placeholder="Example: California Ave, Los Angeless CA 7:00 pm - 8:00 pm" autofocus value="{{ old('locrs') }}" />
                    <x-input-error :messages="$errors->get('locrs')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="youtubeurl" :value="__('youtubeurl')" />
                    <x-text-input id="youtubeurl" class="block mt-1 w-full " type="text" name="youtubeurl" autofocus value="{{ old('youtubeurl') }}" />
                    <x-input-error :messages="$errors->get('youtubeurl')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="banner" :value="__('Banner (If there is no YouTube URL provided, the banner image will be utilized in its place)')" required/>
                    <x-file-input name="banner" id="banner" required/>
                    <x-input-error :messages="$errors->get('banner')" class="mt-2" />
                </div>

				<!-- <div class="mt-4">
                    <x-input-label for="banner_ar" :value="__('Banner AR')" />
                    <x-file-input name="banner_ar" id="banner_ar" />
                    <x-input-error :messages="$errors->get('banner_ar')" class="mt-2" />
                </div> -->

                <div class="mt-4">
                    <x-input-label for="short_description" :value="__('Short Description')" />
                    <x-text-area placeholder="Add description" name="short_description" id="short_description" value="{{ old('short_description') }}"  required/>
                    <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="short_description_ar" :value="__('Short Description Ar')" />
                    <x-text-area placeholder="Add description" name="short_description_ar" id="short_description_ar" value="{{ old('short_description_ar') }}"  required/>
                    <x-input-error :messages="$errors->get('short_description_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="short_description_rs" :value="__('Short Description Rs')" />
                    <x-text-area placeholder="Add description" name="short_description_ar" id="short_description_rs" value="{{ old('short_description_rs') }}"  required/>
                    <x-input-error :messages="$errors->get('short_description_rs')" class="mt-2" />
                </div>

  				<div class="mt-4">
                    <x-input-label for="thumbnail_image" :value="__('Thumbnail Image')" />
                    <x-file-input name="thumbnail_image" id="thumbnail_image"  required/>
                    <x-input-error :messages="$errors->get('thumbnail_image')" class="mt-2" />
                </div>
                
                  <!-- <div class="mt-4">
                    <x-input-label for="thumbnail_image_ar" :value="__('Thumbnail Image Ar')" />
                    <x-file-input name="thumbnail_image_ar" id="thumbnail_image_ar"  required/>
                    <x-input-error :messages="$errors->get('thumbnail_image_ar')" class="mt-2" />
                </div> -->
                
            

                
                
                
                 <!-- <div class="mt-4">
                    <x-input-label for="banner_title" :value="__('Banner Title')" />
                    <x-text-input id="banner_title" class="block mt-1 w-full" type="text" name="banner_title" autofocus value="{{ old('banner_title') }}" />
                    <x-input-error :messages="$errors->get('banner_title')" class="mt-2" />
                </div>
                      
                 <div class="mt-4">
                    <x-input-label for="banner_title_ar" :value="__('Banner Title Ar')" />
                    <x-text-input id="banner_title_ar" class="block mt-1 w-full" type="text" name="banner_title_ar" autofocus value="{{ old('banner_title_ar') }}"/>
                    <x-input-error :messages="$errors->get('banner_title_ar')" class="mt-2" />
                </div> -->
                 
                 
                  <div class="mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <x-text-area name="description" id="description" value="{{ old('description') }}"/>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                
                
                <div class="mt-4">
                    <x-input-label for="description_ar" :value="__('Description Ar')" />
                    <x-text-area name="description_ar" id="description_ar" value="{{ old('description_ar') }}"/>
                    <x-input-error :messages="$errors->get('description_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="description_rs" :value="__('Description Rs')" />
                    <x-text-area name="description_rs" id="description_rs" value="{{ old('description_rs') }}"/>
                    <x-input-error :messages="$errors->get('description_rs')" class="mt-2" />
                </div>
                
                
                 <div class="mt-4">
                    <x-input-label for="priority" :value="__('Priority')" />
                    <x-text-input id="priority" class="block mt-1 w-full" type="text" name="priority" autofocus value="{{ old('priority') }}"/>
                    <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="featured" >Featured(Only one post can be featured at a time)</label>
                    <input id="featured" class="block mt-1" type="checkbox" name="featured" @if(old('featured')) checked ="checked" @endif autofocus />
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
