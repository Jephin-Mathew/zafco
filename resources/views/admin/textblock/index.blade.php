<x-app-layout>
  

          <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Textblock</strong>
            	<a href="{{ route('admin.textblock.create') }}" class="btn btn-sm btn-primary">
            	Create
            	</a>	
            </div>
            <div class="card-body">
              <div class="example">
                 
                    <table class="table">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Section</th>
                          <th scope="col">Title</th>
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                       @forelse ($list as $key => $item)
                        <tr>
                          <td>{{ $key +1 }}</td>
                          
                          <td>{{ $item->section }}</td>
                          <td>{{ $item->title  }}</td>

                          <td>
                          	<a class="btn btn-primary" href="{{ route('admin.textblock.edit', $item->id) }}">Edit</i></a>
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
