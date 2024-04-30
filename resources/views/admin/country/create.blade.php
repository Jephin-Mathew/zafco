<x-app-layout>
  

            <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Add Country </strong>
            	<a href="{{ route('admin.country') }}" class="btn btn-sm btn-primary">
            	Back
            	</a>	
            </div>
            <div class="card-body">
              <div class="example">
                  @include('admin.country.create-form')
              </div>
            </div>
          </div>
          
          
          
          
          
          
          
          
          
          
          
          
          
     
</x-app-layout>
