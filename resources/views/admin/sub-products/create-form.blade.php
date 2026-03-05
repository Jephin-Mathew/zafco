<section>
    <form method="POST" action="{{ route('admin.sub-products.store') }}">
        @csrf
        <div class="mt-4">
            <x-input-label for="product_id" :value="__('Parent Product')" />
            <select class="form-control" name="product_id" id="product_id" required>
                <option value="">Select Parent Product</option>
                @foreach ($products as $product)
                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                    {{ $product->title }}
                </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="title_1" :value="__('Sub product title')" />
            <x-text-input id="title_1" class="block mt-1 w-full" type="text" name="title_1" autofocus value="{{ old('title_1') }}"/>
            <x-input-error :messages="$errors->get('title_1')" class="mt-2" />
        </div>

        {{-- <div class="mt-4">
            <x-input-label for="title_2" :value="__('Sub Title 2 (Optional)')" />
            <x-text-input id="title_2" class="block mt-1 w-full" type="text" 
                name="title_2" value="{{ old('title_2') }}" />
            <x-input-error :messages="$errors->get('title_2')" class="mt-2" />
        </div> --}}

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">
                Create
            </x-primary-button>
        </div>
    </form>
</section>