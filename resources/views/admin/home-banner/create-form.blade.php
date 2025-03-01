<section>

   
   <form method="POST" action="{{ route('admin.home-banner.store') }}" enctype="multipart/form-data">
                @csrf
                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" autofocus value="{{ old('title') }}"/>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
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
                    <x-input-label for="video" :value="__('Video (optional)')" />
                    <x-file-input name="video" id="video" accept="video/*" />
                    <x-input-error :messages="$errors->get('video')" class="mt-2" />
                </div>
                
                


                <div class="mt-4">
                    <x-input-label for="banner" :value="__('Image')" />
                    <x-file-input name="banner" id="banner" />
                    <x-input-error :messages="$errors->get('banner')" class="mt-2" />
                </div>

				<div class="mt-4">
                    <x-input-label for="banner_ar" :value="__('Image AR')" />
                    <x-file-input name="banner_ar" id="banner_ar" />
                    <x-input-error :messages="$errors->get('banner_ar')" class="mt-2" />
                </div>
				<div class="mt-4">
                    <x-input-label for="banner_ar" :value="__('Image RS')" />
                    <x-file-input name="banner_ar" id="banner_rs" />
                    <x-input-error :messages="$errors->get('banner_ar')" class="mt-2" />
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
