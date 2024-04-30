
<x-app-layout>
  

          <div class="car"></div>
          <div class="card mb-4">
            <div class="card-header"><strong>Contact Us Message</strong>
            </div>
            <div class="card-body">
              <div class="example">
                 
                    <table class="table" >
                      <thead>
                        <tr>
                          <th scope="col">Message</th>
                          
                         
                        </tr>
                      </thead>
                      <tbody>
                     
                        <tr>
                        <td colspan="5">{{$message}}</td>
</tr>

                @if($message==NULL)        
                <td colspan="5">Empty Message.</td>
                @endif
                
         
                         
                      </tbody>
                    </table>
                  </div>
            </div>
          </div>
          
          
          
          
    
          
          
          
          
          
     
</x-app-layout>
