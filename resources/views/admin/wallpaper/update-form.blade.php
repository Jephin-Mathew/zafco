<section>
    <form method="POST" action="{{ route('admin.wallpaper.update', $wallpaper->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="mt-4">
            <x-input-label for="title" :value="__('Title')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" value="{{ $wallpaper->title }}" autofocus />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <!-- Image -->
        <div class="mt-4">
            <x-input-label for="image" :value="__('Image')" />
            <x-file-input name="image" id="image" />
            <x-input-error :messages="$errors->get('image')" class="mt-2" />
            @if(!empty($wallpaper->image))
                <img src="{{ asset('images/' . $wallpaper->image) }}" width="150px" height="150px" alt="Wallpaper Image">
            @endif
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">
                {{ __('Update') }}
            </x-primary-button>
        </div>
    </form>
</section>