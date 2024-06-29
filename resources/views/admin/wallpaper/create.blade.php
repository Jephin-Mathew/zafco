<x-app-layout>
  

    <div class="car"></div>
  <div class="card mb-4">
    <div class="card-header"><strong>Upload Wallpaper </strong>
        <a href="{{ route('admin.wallpaper') }}" class="btn btn-sm btn-primary">
        Back
        </a>	
    </div>
    <div class="card-body">
      <div class="example">
          @include('admin.wallpaper.create-form')
      </div>
    </div>
  </div>
  
</x-app-layout>
