<x-app-layout>
  

          <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Events</strong>
            	<a href="{{ route('admin.event.create') }}" class="btn btn-sm btn-primary">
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
                          <th scope="col">Thumbnail</th>
                          <th scope="col">Image Gallery</th>
                          <th scope="col">Published</th>
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                       @forelse ($list as $key => $item)
                        <tr>
                          <td>{{ $key +1 }}</td>
                          
                          <td>{{ $item->title }}</td>
                          <td>
                          <img src='{{url("/uploads")}}/{{ $item->thumbnail_image }}' width="150px" height="150px">
                          </td>
                          <td><a class="btn btn-primary" href="{{ route('admin.event.img', $item->id) }}">Upload</i></a></td>
                          <td>{{  ($item->status)?"Yes":"No" }}</td>
                          <td>
                          	<a class="btn btn-primary" href="{{ route('admin.event.edit', $item->id) }}">Edit</i></a>
                          		<a class="btn btn-danger" href="{{ route('admin.event.destroy', $item->id) }}">Delete</i></a>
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
