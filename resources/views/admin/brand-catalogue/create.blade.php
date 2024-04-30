<x-app-layout>
  

            <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Add Catalogue</strong>
            	<a href="{{ route('admin.brand-catalogue') }}" class="btn btn-sm btn-primary">
            	Back
            	</a>	
            </div>
            <div class="card-body">
              <div class="example">
                  @include('admin.brand-catalogue.create-form')
              </div>
            </div>
          </div>
          
          
          
          
          
          
          
          
          
          
          
          
          
     
</x-app-layout>
