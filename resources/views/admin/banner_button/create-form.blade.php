<section>
    <form method="POST" action="{{ route('admin.banner_button.store') }}">
        @csrf
        
        <!-- Select Banner -->
        <div class="mt-4">
            <label for="banner_id" class="block font-medium text-sm text-gray-700">Select Banner</label>
            <select name="banner_id" id="banner_id" class="block mt-1 w-full" required>
                <option value="">-- Select Banner --</option>
                @foreach ($banners as $banner)
                    <option value="{{ $banner->id }}" {{ old('banner_id') == $banner->id ? 'selected' : '' }}>
                        {{ $banner->title }}
                    </option>
                @endforeach
            </select>
            @error('banner_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Button 1 (English) -->
        <div class="mt-4">
            <x-input-label for="title" :value="__('Button 1 Text (English)')" />
            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" value="{{ old('title') }}" required />
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="link" :value="__('Button 1 Link (English)')" />
            <x-text-input id="link" class="block mt-1 w-full" type="url" name="link" value="{{ old('link') }}" required />
            @error('link') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Button 2 (English) -->
        <div class="mt-4">
            <x-input-label for="title_2" :value="__('Button 2 Text (English)')" />
            <x-text-input id="title_2" class="block mt-1 w-full" type="text" name="title_2" value="{{ old('title_2') }}" />
            @error('title_2') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="link_2" :value="__('Button 2 Link (English)')" />
            <x-text-input id="link_2" class="block mt-1 w-full" type="url" name="link_2" value="{{ old('link_2') }}" />
            @error('link_2') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Button 1 (Arabic) -->
        <div class="mt-4">
            <x-input-label for="title_ar" :value="__('Button 1 Text (Arabic)')" />
            <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" value="{{ old('title_ar') }}" />
            @error('title_ar') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="link_ar" :value="__('Button 1 Link (Arabic)')" />
            <x-text-input id="link_ar" class="block mt-1 w-full" type="url" name="link_ar" value="{{ old('link_ar') }}" />
            @error('link_ar') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Button 2 (Arabic) -->
        <div class="mt-4">
            <x-input-label for="title_ar2" :value="__('Button 2 Text (Arabic)')" />
            <x-text-input id="title_ar2" class="block mt-1 w-full" type="text" name="title_ar2" value="{{ old('title_ar2') }}" />
            @error('title_ar2') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="link_ar2" :value="__('Button 2 Link (Arabic)')" />
            <x-text-input id="link_ar2" class="block mt-1 w-full" type="url" name="link_ar2" value="{{ old('link_ar2') }}" />
            @error('link_ar2') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Button 1 (Russian) -->
        <div class="mt-4">
            <x-input-label for="title_rs" :value="__('Button 1 Text (Russian)')" />
            <x-text-input id="title_rs" class="block mt-1 w-full" type="text" name="title_rs" value="{{ old('title_rs') }}" />
            @error('title_rs') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="link_rs" :value="__('Button 1 Link (Russian)')" />
            <x-text-input id="link_rs" class="block mt-1 w-full" type="url" name="link_rs" value="{{ old('link_rs') }}" />
            @error('link_rs') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Button 2 (Russian) -->
        <div class="mt-4">
            <x-input-label for="title_rs2" :value="__('Button 2 Text (Russian)')" />
            <x-text-input id="title_rs2" class="block mt-1 w-full" type="text" name="title_rs2" value="{{ old('title_rs2') }}" />
            @error('title_rs2') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="link_rs2" :value="__('Button 2 Link (Russian)')" />
            <x-text-input id="link_rs2" class="block mt-1 w-full" type="url" name="link_rs2" value="{{ old('link_rs2') }}" />
            @error('link_rs2') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Publish Status -->
        <div class="mt-4">
            <label for="status">Publish</label>
            <input id="status" class="block mt-1" type="checkbox" name="status" value="1" {{ old('status') ? 'checked' : '' }} />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">Create</x-primary-button>
        </div>
    </form>
</section>
