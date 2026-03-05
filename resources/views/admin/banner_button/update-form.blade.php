<section>
    <form method="POST" action="{{ route('admin.banner_button.update', $bannerButton->id) }}">
        @csrf
        @method('PUT')

        <div class="mt-4">
            <x-input-label for="banner_id" :value="__('Select Banner')" />
            <select id="banner_id" name="banner_id" class="block mt-1 w-full">
                @foreach($banners as $banner)
                    <option value="{{ $banner->id }}" {{ $bannerButton->banner_id == $banner->id ? 'selected' : '' }}>
                        {{ $banner->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mt-4">
            <x-input-label for="title" :value="__('Button 1 Text (English)')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" value="{{ old('title', $bannerButton->title) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="link" :value="__('Button 1 Link (English)')" />
            <x-text-input id="link" class="block mt-1 w-full" type="url" name="link" value="{{ old('link', $bannerButton->link) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="title_2" :value="__('Button 2 Text (English)')" />
            <x-text-input id="title_2" class="block mt-1 w-full" type="text" name="title_2" value="{{ old('title_2', $bannerButton->title_2) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="link_2" :value="__('Button 2 Link (English)')" />
            <x-text-input id="link_2" class="block mt-1 w-full" type="url" name="link_2" value="{{ old('link_2', $bannerButton->link_2) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="title_ar" :value="__('Button 1 Text (Arabic)')" />
            <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" value="{{ old('title_ar', $bannerButton->title_ar) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="link_ar" :value="__('Button 1 Link (Arabic)')" />
            <x-text-input id="link_ar" class="block mt-1 w-full" type="url" name="link_ar" value="{{ old('link_ar', $bannerButton->link_ar) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="title_ar2" :value="__('Button 2 Text (Arabic)')" />
            <x-text-input id="title_ar2" class="block mt-1 w-full" type="text" name="title_ar2" value="{{ old('title_ar2', $bannerButton->title_ar2) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="link_ar2" :value="__('Button 2 Link (Arabic)')" />
            <x-text-input id="link_ar2" class="block mt-1 w-full" type="url" name="link_ar2" value="{{ old('link_ar2', $bannerButton->link_ar2) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="title_rs" :value="__('Button 1 Text (Russian)')" />
            <x-text-input id="title_rs" class="block mt-1 w-full" type="text" name="title_rs" value="{{ old('title_rs', $bannerButton->title_rs) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="link_rs" :value="__('Button 1 Link (Russian)')" />
            <x-text-input id="link_rs" class="block mt-1 w-full" type="url" name="link_rs" value="{{ old('link_rs', $bannerButton->link_rs) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="title_rs2" :value="__('Button 2 Text (Russian)')" />
            <x-text-input id="title_rs2" class="block mt-1 w-full" type="text" name="title_rs2" value="{{ old('title_rs2', $bannerButton->title_rs2) }}" />
        </div>

        <div class="mt-4">
            <x-input-label for="link_rs2" :value="__('Button 2 Link (Russian)')" />
            <x-text-input id="link_rs2" class="block mt-1 w-full" type="url" name="link_rs2" value="{{ old('link_rs2', $bannerButton->link_rs2) }}" />
        </div>

        <div class="mt-4">
            <label for="status">Publish</label>
            <input id="status" class="block mt-1" type="checkbox" name="status" value="1" {{ $bannerButton->status ? 'checked' : '' }} />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">Update</x-primary-button>
        </div>
    </form>
</section>
