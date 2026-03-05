<x-app-layout>
    <div class="card mb-4">
        <div class="card-header"><strong>Edit Banner Button</strong>
            <a href="{{ route('admin.banner_button.index') }}" class="btn btn-sm btn-primary">Back</a>
        </div>
        <div class="card-body">
            @include('admin.banner_button.update-form')
        </div>
    </div>
</x-app-layout>
