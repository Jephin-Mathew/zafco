{{-- <x-app-layout>
    <div class="car"></div>
  <div class="card mb-4">
    <div class="card-header"><strong>Update Wallpaper</strong>
        <a href="{{ route('admin.wallpaper') }}" class="btn btn-sm btn-primary">
        Back
        </a>	
    </div>
    <div class="card-body">
      <div class="example">
          @include('admin.wallpaper.update-form')
      </div>
    </div>
  </div>
</x-app-layout> --}}
<x-app-layout>
  <div class="card mb-4">
      <div class="card-header">
          <strong>Update Wallpaper</strong>
          <a href="{{ route('admin.wallpaper') }}" class="btn btn-sm btn-primary">Back</a>
      </div>
      <div class="card-body">
          <div class="example">
              @include('admin.wallpaper.update-form')
          </div>
      </div>
  </div>
</x-app-layout>