<section>
    <form method="POST" action="{{ route('admin.sub-products.update', $subProduct->id) }}">

        @csrf
        @method('PUT')

        <div class="mt-4">
            <x-input-label for="product_id" :value="__('Parent Product')" />
            <select class="form-control" name="product_id" id="product_id" required>
                <option value="">Select Parent Product</option>
                @foreach ($products as $product)
                <option value="{{ $product->id }}" 
                    {{ $subProduct->product_id == $product->id ? 'selected' : '' }}>
                    {{ $product->title }}
                </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="title_1" :value="__('title_1')" />
            <x-text-input id="title_1" class="block mt-1 w-full" type="text" 
                name="title_1" value="{{ $subProduct->title_1 }}" required />
            <x-input-error :messages="$errors->get('title_1')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="title_2" :value="__('Title 2 (Optional)')" />
            <x-text-input id="title_2" class="block mt-1 w-full" type="text" 
                name="title_2" value="{{ $subProduct->title_2 }}" />
            <x-input-error :messages="$errors->get('title_2')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">
                Update
            </x-primary-button>
        </div>
    </form>
</section>