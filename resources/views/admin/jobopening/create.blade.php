<x-app-layout>
  

            <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Add Job Opening</strong>
            	<a href="{{ route('admin.job-opening') }}" class="btn btn-sm btn-primary">
            	Back
            	</a>	
            </div>
            <div class="card-body">
              <div class="example">
                  @include('admin.jobopening.create-form')
              </div>
            </div>
          </div>
          
          
          
          
          
          
          
          
          
          
          
          
          
     
</x-app-layout>
