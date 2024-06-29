<section>

   
   <form method="POST" action="{{ route('admin.brand-catalogue.update', $data->id) }}" enctype="multipart/form-data">
                @csrf
                     <div class="mt-4">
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
     
    </div>
                  <div class="mt-4">
    
   
    @error('brand_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
     
    </div>
              
              
               <div class="mt-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" autofocus value="{{ $data->title }}"/>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="title_ar" :value="__('Title (AR)')" />
                    <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" autofocus value="{{ $data->title_ar}}"/>
                    <x-input-error :messages="$errors->get('title_ar')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="title_rs" :value="__('Title (RS)')" />
                    <x-text-input id="title_rs" class="block mt-1 w-full" type="text" name="title_rs" autofocus value="{{ $data->title_rs}}"/>
                    <x-input-error :messages="$errors->get('title_rs')" class="mt-2" />
                </div>
              
              
              
              <div class="mt-4">
                    <x-input-label for="thumbnail_image" :value="__('Thumbnail Image')" />
                    <x-file-input name="thumbnail_image" id="thumbnail_image" />
                    <x-input-error :messages="$errors->get('thumbnail_image')" class="mt-2" />
                    
                      @if(!empty($data->thumbnail_image))
                    <img src='{{url("/uploads")}}/{{ $data->thumbnail_image}}' width="150px" height="150px">
                    @endif
                    
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="thumbnail_image_ar" :value="__('Thumbnail Image Ar')" />
                    <x-file-input name="thumbnail_image_ar" id="thumbnail_image_ar" />
                    <x-input-error :messages="$errors->get('thumbnail_image_ar')" class="mt-2" />
                    
                    @if(!empty($data->thumbnail_image_ar))
                    <img src='{{url("/uploads")}}/{{ $data->thumbnail_image_ar} }' width="150px" height="150px">
                    @endif
                    
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="thumbnail_image_rs" :value="__('Thumbnail Image Rs')" />
                    <x-file-input name="thumbnail_image_rs" id="thumbnail_image_rs" />
                    <x-input-error :messages="$errors->get('thumbnail_image_rs')" class="mt-2" />
                    
                    @if(!empty($data->thumbnail_image_rs))
                    <img src='{{url("/uploads")}}/{{ $data->thumbnail_image_rs} }' width="150px" height="150px">
                    @endif
                    
                </div>
                
                
                
                <div class="mt-4">
                    <x-input-label for="filename" :value="__('Catalogue')" />
                    <x-file-input name="filename" id="filename" />
                    <x-input-error :messages="$errors->get('filename')" class="mt-2" />
                    
                     @if(!empty($data->filename))
                    <a href='{{url("/uploads")}}/{{ $data->filename}}' target="_blank">
                    Download
                    </a>
                    @endif
                    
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
                        Update
                    </x-primary-button>
                </div>
            </form>
            
</section>
