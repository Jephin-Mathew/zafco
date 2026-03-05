<x-app-layout>
    <div class="car"></div>
    <div class="card mb-4">
        <div class="card-header"><strong>Update Sub Product</strong>
            <a href="{{ route('admin.sub-products.index') }}" class="btn btn-sm btn-primary">
                Back
            </a>	
        </div>
        <div class="card-body">
            <div class="example">
                @include('admin.sub-products.update-form')
            </div>
        </div>
    </div>
</x-app-layout>