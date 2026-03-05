<section>

   
   <form method="POST" action="{{ route('admin.product.store') }}" enctype="multipart/form-data">
                @csrf
                
               <!--  <div class="mt-4">
    <label for ="brand_id">Brand</label>
                <select  class="form-control" name="brand_id" id = "brand_id">
    <option value="" selected>Select any brand</option>
    @foreach ($brandList as $key => $val)
       @if (old('brand_id') == $key)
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
                    <x-text-input id="title" class="block mt-1 w-full slug-helper" type="text" name="title" autofocus value="{{ old('title') }}"/>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="slug" :value="__('Slug')" />
                    <x-text-input id="slug" class="block mt-1 w-full slug-wrapper"  type="text" name="slug" autofocus value="{{ old('slug') }}"/>
                    <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                </div>
                
                {{-- @for ($i = 1; $i <= 5; $i++)
                <div class="mt-4">
                    <x-input-label for="sub_product_{{ $i }}" :value="__('Sub Product '.$i)" />
                    <x-text-input id="sub_product_{{ $i }}" class="block mt-1 w-full" type="text" name="sub_product[]" autofocus value="{{ old('sub_product.'.$i) }}" />
                    <x-input-error :messages="$errors->get('sub_product.'.$i)" class="mt-2" />
                </div>
                @endfor --}}
                
                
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
                    <x-input-label for="short_description" :value="__('Home Short Description')" />
                    <x-text-area placeholder="Add description" name="short_description" id="short_description" value="{{ old('short_description') }}"/>
                    <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="short_description_ar" :value="__('Home Short Description Ar')" />
                    <x-text-area placeholder="Add description" name="short_description_ar" id="short_description_ar" value="{{ old('short_description_ar') }}"/>
                    <x-input-error :messages="$errors->get('short_description_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="short_description_rs" :value="__('Home Short Description Rs')" />
                    <x-text-area placeholder="Add description" name="short_description_rs" id="short_description_rs" value="{{ old('short_description_rs') }}"/>
                    <x-input-error :messages="$errors->get('short_description_rs')" class="mt-2" />
                </div>
                
                	<div class="mt-4">
                    <x-input-label for="home_background_image" :value="__('Home Page Background  Image')" />
                    <x-file-input name="home_background_image" id="home_background_image" />
                    <x-input-error :messages="$errors->get('home_background_image')" class="mt-2" />
                </div>
                
                  <div class="mt-4">
                    <x-input-label for="home_background_image_ar" :value="__('Home Page Background Image Ar')" />
                    <x-file-input name="home_background_image_ar" id="home_background_image_ar" />
                    <x-input-error :messages="$errors->get('home_background_image')" class="mt-2" />
                </div>
                  <div class="mt-4">
                    <x-input-label for="home_background_image_rs" :value="__('Home Page Background Image Rs')" />
                    <x-file-input name="home_background_image_rs" id="home_background_image_rs" />
                    <x-input-error :messages="$errors->get('home_background_image')" class="mt-2" />
                </div>
                
                
                
                
                
                <div class="mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <x-text-area name="description" id="description" value="{{ old('description') }}"/>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="description_ar" :value="__('Description Ar')" />
                    <x-text-area  name="description_ar" id="description_ar" value="{{ old('description_ar') }}"/>
                    <x-input-error :messages="$errors->get('description_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="description_rs" :value="__('Description Rs')" />
                    <x-text-area  name="description_rs" id="description_rs" value="{{ old('description_rs') }}"/>
                    <x-input-error :messages="$errors->get('description_rs')" class="mt-2" />
                </div>

  				<div class="mt-4">
                    <x-input-label for="image" :value="__('Image')" />
                    <x-file-input name="image" id="thumbnail_image" />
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
                    <x-input-label for="background_image" :value="__('Background Image')" />
                    <x-file-input name="background_image" id="background_image" />
                    <x-input-error :messages="$errors->get('background_image')" class="mt-2" />
                </div>

<div class="mt-4">
                    <x-input-label for="background_image_ar" :value="__('Background Image Ar')" />
                    <x-file-input name="background_image_ar" id="background_image_ar" />
                    <x-input-error :messages="$errors->get('background_image_ar')" class="mt-2" />
                </div>
<div class="mt-4">
                    <x-input-label for="background_image_rs" :value="__('Background Image Rs')" />
                    <x-file-input name="background_image_rs" id="background_image_rs" />
                    <x-input-error :messages="$errors->get('background_image_rs')" class="mt-2" />
                </div>
                      
                
                  <div class="mt-4">
                    <x-input-label for="our_brand_description" :value="__('Our Brand Description')" />
                    <x-text-area name="our_brand_description" id="our_brand_description" value="{{ old('our_brand_description') }}"/>
                    <x-input-error :messages="$errors->get('our_brand_description')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="our_brand_description_ar" :value="__('Our Brand Description Ar')" />
                    <x-text-area name="our_brand_description_ar" id="our_brand_description_ar" value="{{ old('our_brand_description_ar') }}"/>
                    <x-input-error :messages="$errors->get('our_brand_description_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="our_brand_description_rs" :value="__('Our Brand Description Rs')" />
                    <x-text-area name="our_brand_description_rs" id="our_brand_description_rs" value="{{ old('our_brand_description_rs') }}"/>
                    <x-input-error :messages="$errors->get('our_brand_description_rs')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="partner_brand_description" :value="__('Partner Brand Description')" />
                    <x-text-area name="partner_brand_description" id="partner_brand_description" value="{{ old('partner_brand_description') }}"/>
                    <x-input-error :messages="$errors->get('partner_brand_description')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="partner_brand_description_ar" :value="__('Partner Brand Description Ar')" />
                    <x-text-area name="partner_brand_description_ar" id="partner_brand_description_ar" value="{{ old('partner_brand_description_ar') }}"/>
                    <x-input-error :messages="$errors->get('partner_brand_description_ar')" class="mt-2" />
                </div>
                <div class="mt-4">
                    <x-input-label for="partner_brand_description_rs" :value="__('Partner Brand Description Rs')" />
                    <x-text-area name="partner_brand_description_rs" id="partner_brand_description_rs" value="{{ old('partner_brand_description_rs') }}"/>
                    <x-input-error :messages="$errors->get('partner_brand_description_rs')" class="mt-2" />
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
