
<x-app-layout>
  

            <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header">
            	<a href="{{ route('admin.event') }}" class="btn btn-sm btn-primary">
            	Back
            	</a>	
            </div>
            <div class="card-body">
              <div class="example">
              <section>
              @if (session('success'))
    <div class="col-sm-12">
        <div class="alert  alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    </div>
@endif

@if (session('error'))
    <div class="col-sm-12">
        <div class="alert  alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
        </div>
    </div>
@endif
   
        <form method="POST" action="{{ route('admin.event.img.store') }}" enctype="multipart/form-data">
             @csrf
           
            
               <div class="mt-4">
                 <x-input-label for="img" :value="__('image')" />
                 <x-file-input name="img" id="img" required/>
                 <x-input-error :messages="$errors->get('img')" class="mt-2" />
             </div>
             
          
             
            <input type="text" value="{{$eventid}}" name="eventid" hidden>

             <div class="flex items-center justify-end mt-4">
                 <x-primary-button class="ml-3" style="background-color: blue; color: white;" >
                     Upload
                 </x-primary-button>
             </div>
         </form>
         <br>
         
</section>

<div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Image Gallery</strong>
            		
            </div>
            <div class="card-body">
              <div class="example">
                 
                    <table class="table">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Image</th>
                         
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                       @forelse ($list as $key => $item)
                        <tr>
                          <td>{{ $key +1 }}</td>
                          
                          
                          <td>
                          <img src='{{url("/uploads")}}/{{ $item->img }}' width="150px" height="150px">
                          </td>
                         
                          <td>
                   
                          		<a class="btn btn-danger" href="{{ route('admin.event.destroyimg', $item->id) }}">Delete</i></a>
                          </td>
                        </tr>
                         @empty
                         <tr>
                <td colspan="5">No record found.</td>
                </tr>
            @endforelse
                         
                      </tbody>
                    </table>
                  </div>
            </div>
          </div>
          
              </div>
            </div>
          </div>
          
          
          
          
          
          
          
          
          
          
          
          
          
     
</x-app-layout>