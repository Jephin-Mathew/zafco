<x-app-layout>
  

          <div class="car"></div>
          <div class="card mb-4">
          
            <div class="card-body">
              <div class="example">
                 
                    <table class="table">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">First Name</th>
                          <th scope="col">Last Name</th>
                          <th scope="col">Email</th>
                          <th scope="col">Phone Number</th>
                          <th scope="col">Job Title</th>
                          <th scope="col">Resume</th>
                        </tr>
                      </thead>
                      <tbody>
                       @forelse ($list as $key => $item)
                        <tr>
                          <td>{{ $key +1 }}</td>
                          
                          <td>{{ $item->fname }}</td>
                          <td>
                          {{ $item->lname}}
                          </td>
                          <td>{{ $item->email }}</td>
                          
                          <td>{{ $item->phno}}</td>
                          <td>{{ $item->job_title }}</td>
                          <td><a class="btn btn-primary" href="{{ route('admin.job-opening.download', $item->id) }}">Download</i></a></td>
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
