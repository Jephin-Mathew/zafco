<x-app-layout>
    <div class="car"></div>
  <div class="card mb-4">
    <div class="card-header"><strong>Update Testimonials</strong>
        <a href="{{ route('admin.testimonial') }}" class="btn btn-sm btn-primary">
        Back
        </a>	
    </div>
    <div class="card-body">
      <div class="example">
          @include('admin.testimonial.update-form')
      </div>
    </div>
  </div>
</x-app-layout>
