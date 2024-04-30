<x-app-layout>
  

          <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Brand Catalogue Download</strong>
            		
            </div>
            <div class="card-body">
              <div class="example">
                 
                    <table class="table">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Name</th>
                          <th scope="col">Email</th>
                          <th scope="col">Brand</th>
                          <th scope="col">Product</th>
                          <th scope="col">Time</th>
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                       @forelse ($list as $key => $item)
                        <tr>
                          <td>{{ $key +1 }}</td>
                          
                          <td>{{ $item->name}}</td>
                          
                          <td>{{ $item->email}}</td>
                          
                            <td>
                            <?php
                           $id=\DB::select("select * from brands where id=?", [$item->brand_id]);
                           if(isset($id))
                              {
                                  foreach($id as $brand_name)
                                  echo $brand_name->title;
                              }                           
                           ?>
                            
                           </td>
                        
                          
                        <td>
                        <?php
                           $id=\DB::select("select * from product where id=?", [$item->product_id]);
                           if(isset($id))
                              {
                                  foreach($id as $pro_name)
                                  echo $pro_name->title;
                              }                           
                           ?>
                        </td>
                        <td>{{ $item->created_at}}</td>
                          <td>
                          	
                          		<a class="btn btn-danger" href="{{ route('admin.brand-catalogue-download.down', $item->id) }}">Delete</i></a>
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
