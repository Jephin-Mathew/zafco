<section>
   
   <form method="POST" action="{{ route('admin.textblock.update', $data->id) }}" enctype="multipart/form-data">
                @csrf


  				<div class="mt-4">
                    <x-input-label for="section" :value="__('Section')" />
                    <x-text-input id="section" class="block mt-1 w-full" type="text" name="section" value="{{ $data->section }}" autofocus />
                    <x-input-error :messages="$errors->get('section')" class="mt-2" />
                </div>
                
                                <div class="mt-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" value="{{ $data->title }}" autofocus />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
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
                    <x-input-label for="description" :value="__('Description')" />
                    <x-text-area name="description" id="description" value="{!! $data->description !!}"/>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="description_ar" :value="__('Description Ar')" />
                    <x-text-area  name="description_ar" id="description_ar" value="{!! $data->description_ar !!}"/>
                    <x-input-error :messages="$errors->get('description_ar')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="description_rs" :value="__('Description Rs')" />
                    <x-text-area  name="description_rs" id="description_rs" value="{!! $data->description_rs !!}"/>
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
                    <x-input-label for="image_ar" :value="__('Image AR')" />
                    <x-file-input name="image_ar" id="banner_ar" />
                    <x-input-error :messages="$errors->get('image_ar')" class="mt-2" />
                @if(!empty($data->image_ar))
                    <img src='{{url("/uploads")}}/{{ $data->image_ar }}' width="150px" height="150px">
               @endif
                </div>
				
				<div class="mt-4">
                    <x-input-label for="image_rs" :value="__('Image RS')" />
                    <x-file-input name="image_rs" id="banner_rs" />
                    <x-input-error :messages="$errors->get('image_rs')" class="mt-2" />
                @if(!empty($data->image_rs))
                    <img src='{{url("/uploads")}}/{{ $data->image_rs }}' width="150px" height="150px">
               @endif
                </div>
                

                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="ml-3">
                        Update
                    </x-primary-button>
                </div>
            </form>
            
</section>
