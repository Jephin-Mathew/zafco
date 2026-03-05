<x-app-layout>
    <div class="card mb-4">
        <div class="card-header"><strong>Create Banner Button</strong>
            <a href="{{ route('admin.banner_button.index') }}" class="btn btn-sm btn-primary">Back</a>
        </div>
        <div class="card-body">
            @include('admin.banner_button.create-form')
        </div>
    </div>
</x-app-layout>