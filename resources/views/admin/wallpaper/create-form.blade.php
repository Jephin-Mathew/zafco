
 <section>
    <form method="POST" action="{{ route('admin.wallpaper.store') }}" enctype="multipart/form-data">
        @csrf
        <!-- Title -->
        <div class="mt-4">
            <x-input-label for="title" :value="__('Title')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" autofocus value="{{ old('title') }}"/>
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <!-- Image -->
        <div class="mt-4">
            <x-input-label for="image" :value="__('Image')" />
            <x-file-input name="image" id="image" />
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">
                {{ __('Upload') }}
            </x-primary-button>
        </div>
    </form>
</section>

{{-- <section>
    <form method="POST" action="{{ route('admin.wallpaper.store') }}" enctype="multipart/form-data" id="create-wallpaper-form">
        @csrf
        <!-- Title -->
        <div class="mt-4">
            <x-input-label for="title" :value="__('Title')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" autofocus value="{{ old('title') }}"/>
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <!-- Image -->
        <div class="mt-4">
            <x-input-label for="image" :value="__('Image')" />
            <x-file-input name="image" id="image" />
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">
                {{ __('Upload') }}
            </x-primary-button>
        </div>
    </form>
</section> --}}
