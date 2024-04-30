<x-app-layout>
  

          <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Home Banners</strong>
            	<a href="{{ route('admin.home-banner.create') }}" class="btn btn-sm btn-primary">
            	Create
            	</a>	
            </div>
            <div class="card-body">
              <div class="example">
                 
                    <table class="table">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Title</th>
                          <th scope="col">Image</th>
                          <th scope="col">Published</th>
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                       @forelse ($banners as $key => $banner)
                        <tr>
                          <td>{{ $key +1 }}</td>
                          
                          <td>{{ $banner->title }}</td>
                          <td>
                          <img src='{{url("/uploads")}}/{{ $banner->banner }}' width="150px" height="150px">
                          </td>
                          <td>{{  ($banner->status)?"Yes":"No" }}</td>
                          <td>
                          	<a class="btn btn-primary" href="{{ route('admin.home-banner.edit', $banner->id) }}">Edit</i></a>
                          		<a class="btn btn-danger" href="{{ route('admin.home-banner.destroy', $banner->id) }}">Delete</i></a>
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
          
          
          
          
    
          
          
          
          
          
     
</x-app-layout>
