<section>

   
   <form method="POST" action="{{ route('admin.milestone.update', $data->id) }}" enctype="multipart/form-data">
                @csrf
                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" autofocus value="{{ $data->title }}"/>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="title_ar" :value="__('Title (AR)')" />
                    <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" autofocus value="{{ $data->title_ar }}"/>
                    <x-input-error :messages="$errors->get('title_ar')" class="mt-2" />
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
                    <img src='{{url("/uploads")}}/{{ $data->image_ar }}' width="150px" height="150px">
                    @endif
                    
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
