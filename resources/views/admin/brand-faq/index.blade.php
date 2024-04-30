
<x-app-layout>
  

          <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Brand FAQs</strong>
            	<a href="{{ route('admin.brand-faq.create') }}" class="btn btn-sm btn-primary">
            	Create
            	</a>	
            </div>
            <div class="card-body">
              <div class="example">
                 
                    <table class="table">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Brand</th>
                          <th scope="col">Question</th>
                          <th scope="col">Published</th>
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                       @forelse ($list as $key => $item)
                        <tr>
                          <td>{{ $key +1 }}</td>
                          
                          <td>{{ $item->brand_id}}</td>
                          <td>{{ $item->question}}</td>
                        <td>{{  ($item->status)?"Yes":"No" }}</td>
                          <td>
                          	<a class="btn btn-primary" href="{{ route('admin.brand-faq.edit', $item->id) }}">Edit</i></a>
                          		<a class="btn btn-danger" href="{{ route('admin.brand-faq.destroy', $item->id) }}">Delete</i></a>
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
