<section>

   
   <form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data">
                @csrf
                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full slug-helper" type="text" name="title" autofocus value="{{ old('title') }}"/>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="slug" :value="__('Slug')" />
                    <x-text-input id="slug" class="block mt-1 w-full slug-wrapper"  type="text" name="slug" autofocus value="{{ old('slug') }}"/>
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
                    <x-text-area placeholder="Add description" name="short_description" id="short_description" value="{{ old('short_description') }}"/>
                    <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="short_description_ar" :value="__('Short Description Ar')" />
                    <x-text-area placeholder="Add description" name="short_description_ar" id="short_description_ar" value="{{ old('short_description_ar') }}"/>
                    <x-input-error :messages="$errors->get('short_description_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="short_description_rs" :value="__('Short Description Rs')" />
                    <x-text-area placeholder="Add description" name="short_description_rs" id="short_description_rs" value="{{ old('short_description_rs') }}"/>
                    <x-input-error :messages="$errors->get('short_description_rs')" class="mt-2" />
                </div>

  				<div class="mt-4">
                    <x-input-label for="thumbnail_image" :value="__('Thumbnail Image')" />
                    <x-file-input name="thumbnail_image" id="thumbnail_image" />
                    <x-input-error :messages="$errors->get('thumbnail_image')" class="mt-2" />
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="thumbnail_image_ar" :value="__('Thumbnail Image Ar')" />
                    <x-file-input name="thumbnail_image_ar" id="thumbnail_image_ar" />
                    <x-input-error :messages="$errors->get('thumbnail_image_ar')" class="mt-2" />
                </div>
                  <div class="mt-4">
                    <x-input-label for="thumbnail_image_rs" :value="__('Thumbnail Image Rs')" />
                    <x-file-input name="thumbnail_image_rs" id="thumbnail_image_rs" />
                    <x-input-error :messages="$errors->get('thumbnail_image_rs')" class="mt-2" />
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
                    <x-input-label for="banner_title" :value="__('Banner Title')" />
                    <x-text-input id="banner_title" class="block mt-1 w-full" type="text" name="banner_title" autofocus value="{{ old('banner_title') }}"/>
                    <x-input-error :messages="$errors->get('banner_title')" class="mt-2" />
                </div>
                      
                 <div class="mt-4">
                    <x-input-label for="banner_title_ar" :value="__('Banner Title Ar')" />
                    <x-text-input id="banner_title_ar" class="block mt-1 w-full" type="text" name="banner_title_ar" autofocus value="{{ old('banner_title_ar') }}"/>
                    <x-input-error :messages="$errors->get('banner_title_ar')" class="mt-2" />
                </div>
                 <div class="mt-4">
                    <x-input-label for="banner_title_rs" :value="__('Banner Title Rs')" />
                    <x-text-input id="banner_title_rs" class="block mt-1 w-full" type="text" name="banner_title_rs" autofocus value="{{ old('banner_title_rs') }}"/>
                    <x-input-error :messages="$errors->get('banner_title_rs')" class="mt-2" />
                </div>
                 
                 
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
