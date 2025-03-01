<section>
    <form method="POST" action="{{ route('admin.testimonial.update', $data->id) }}" enctype="multipart/form-data">
        @csrf
        <!-- Name -->
        <div class="mt-4">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full slug-helper" type="text" name="name" autofocus value="{{ $data->name }}" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="slug" :value="__('Slug')" />
            <x-text-input id="slug" class="block mt-1 w-full slug-wrapper" type="text" name="slug" autofocus value="{{ $data->slug }}"/>
            <x-input-error :messages="$errors->get('slug')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="name_ar" :value="__('Name (AR)')" />
            <x-text-input id="name_ar" class="block mt-1 w-full" type="text" name="name_ar" autofocus value="{{ $data->name_ar }}" />
            <x-input-error :messages="$errors->get('name_ar')" class="mt-2" />
        </div>

        <!-- Position -->
        <div class="mt-4">
            <x-input-label for="position" :value="__('Position')" />
            <x-text-input id="position" class="block mt-1 w-full" type="text" name="position" autofocus value="{{ $data->position }}" />
            <x-input-error :messages="$errors->get('position')" class="mt-2" />
        </div>
        <div class="mt-4">
            <x-input-label for="position_ar" :value="__('Position Ar')" />
            <x-text-input id="position_ar" class="block mt-1 w-full" type="text" name="position_ar" autofocus value="{{ $data->position_ar }}" />
            <x-input-error :messages="$errors->get('position_ar')" class="mt-2" />
        </div>

        <!-- Short Description -->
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

        <!-- Client Image -->
        <div class="mt-4">
            <x-input-label for="image" :value="__('Client Image')" />
            <x-file-input name="image" id="image" />
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
            
            @if (!empty($data->image))
                <img src="{{ url('/uploads') }}/{{ $data->image }}" width="150px" height="150px">
            @endif
        </div>
        <div class="mt-4">
            <x-input-label for="image_ar" :value="__('Client Image Ar')" />
            <x-file-input name="image_ar" id="image_ar" />
            <x-input-error :messages="$errors->get('image_ar')" class="mt-2" />
            
            @if (!empty($data->image_ar))
                <img src="{{ url('/uploads') }}/{{ $data->image }}" width="150px" height="150px">
            @endif
        </div>

        <!-- Client Logo -->
        <div class="mt-4">
            <x-input-label for="logo" :value="__('Client Logo')" />
            <x-file-input name="logo" id="logo" />
            <x-input-error :messages="$errors->get('logo')" class="mt-2" />
            
            @if (!empty($data->logo))
                <img src="{{ url('/uploads') }}/{{ $data->logo }}" width="150px" height="150px">
            @endif
        </div>
        <div class="mt-4">
            <x-input-label for="logo_ar" :value="__('Client Logo Ar')" />
            <x-file-input name="logo_ar" id="logo_ar" />
            <x-input-error :messages="$errors->get('logo_ar')" class="mt-2" />
            @if (!empty($data->logo_ar))
                <img src="{{ url('/uploads') }}/{{ $data->logo_ar }}" width="150px" height="150px">
            @endif
        </div>

        <!-- Publish -->
        <div class="mt-4">
            <label for="status" >Publish</label>
            <input id="status" class="block mt-1" type="checkbox" name="status" @if($data->status) checked ="checked" @endif autofocus />
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">
                Update
            </x-primary-button>
        </div>
    </form>
</section>
