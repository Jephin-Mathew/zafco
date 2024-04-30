
<x-app-layout>
  

          <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Contact Us</strong>
            </div>
            <div class="card-body">
              <div class="example">
                 
                    <table class="table" >
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Name</th>
                          <th scope="col">Email</th>
                          <th scope="col">Phone Number</th>
                          <th scope="col">Enquiry Type</th>
                          <th scope="col">Message</th>
                          <th scope="col">Brand</th>
                          <th scope="col">product</th>
                          
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                       @forelse ($list as $key => $item)
                        <tr>
                          <td>{{ $key +1 }}</td>
                          
                          <td>{{ $item->first_name }}</td>
                          <td>{{ $item->email }}</td>
                          <td>{{ $item->phone_number }}</td>
                          <td>@if($item->request_type=='B2B Enquiry') Consumer Enquiry @endif
                              @if($item->request_type=='B2C Enquiry') Business Enquiry @endif
                          </td>
                          <td> <a class="btn btn-info" href="{{ route('admin.contact-us.view', $item->id) }}">View</i></a></td>
                          <td>
                           <?php
                              if($item->tyre_type=="0")
                              {
                                $add="";
                              }
                              else{
                                $add=$item->tyre_type;
                              }
                           $id=\DB::select("select *from product where id=?", [$item->product_id]);
                           if(isset($id))
                              {
                                  foreach($id as $product_name)
                                  echo $add." ".$product_name->title;
                              }                           
                           ?>
                          </td>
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
                          		<a class="btn btn-danger" href="{{ route('admin.contact-us.destroy', $item->id) }}">Delete</i></a>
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
