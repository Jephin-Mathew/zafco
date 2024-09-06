<x-app-layout>

    <div class="car"></div>
  <div class="card mb-4">
    <div class="card-header"><strong>Upload Wallpaper </strong>
        <a href="{{ route('admin.wallpaper') }}" class="btn btn-sm btn-primary">
        Back
        </a>	
    </div>
    <div class="card-body">
      <div class="example">
          @include('admin.wallpaper.create-form')
      </div>
    </div>
  </div>
  
</x-app-layout>




{{-- <x-app-layout>
  <div class="card mb-4">
      <div class="card-header">
          <strong>Upload Wallpaper</strong>
          <a href="{{ route('admin.wallpaper') }}" class="btn btn-sm btn-primary">Back</a>
      </div>
      <div class="card-body">
          <div class="example">
              @include('admin.wallpaper.create-form')
          </div>
      </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script>
      document.addEventListener('DOMContentLoaded', function () {
          const form = document.querySelector('form');

          form.addEventListener('submit', function (event) {
              event.preventDefault();

              const formData = new FormData(form);

              axios.post('{{ route('admin.wallpaper.store') }}', formData)
                  .then(response => {
                      console.log('Success:', response.data); // Detailed success response
                  })
                  .catch(error => {
                      if (error.response) {
                          console.log('Error status:', error.response.status); // HTTP status code
                          console.log('Validation errors:', error.response.data.errors); // Validation errors
                          console.log('Error message:', error.response.data.error); // Other errors
                      } else if (error.request) {
                          console.log('Request made but no response received:', error.request);
                      } else {
                          console.log('Error setting up request:', error.message);
                      }
                  });
          });
      });
  </script>
</x-app-layout> --}}

{{-- <x-app-layout>
  <div class="card mb-4">
      <div class="card-header">
          <strong>Upload Wallpaper</strong>
          <a href="{{ route('admin.wallpaper') }}" class="btn btn-sm btn-primary">Back</a>
      </div>
      <div class="card-body">
          <div class="example">
              @include('admin.wallpaper.create-form')
          </div>
      </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script>
      document.addEventListener('DOMContentLoaded', function () {
          const form = document.querySelector('form');

          form.addEventListener('submit', function (event) {
              event.preventDefault();

              const formData = new FormData(form);

              axios.post('{{ route('admin.wallpaper.store') }}', formData)
                  .then(response => {
                      console.log(response.data.message); // Success message
                      console.log(response.data.wallpaper); // Newly created wallpaper data
                      // You can optionally redirect or show a success message here
                  })
                  .catch(error => {
                      if (error.response) {
                          console.log('Error status:', error.response.status); // HTTP status code
                          console.log('Errors from server:', error.response.data.errors); // Validation errors
                          console.log('Error message:', error.response.data.error); // Other errors
                          // Handle displaying errors to the user, e.g., using a toast or alert
                      } else if (error.request) {
                          console.log('Request made but no response received:', error.request);
                      } else {
                          console.log('Error setting up request:', error.message);
                      }
                  });
          });
      });
  </script>
</x-app-layout> --}}



{{-- <x-app-layout>
  <div class="card mb-4">
      <div class="card-header">
          <strong>Upload Wallpaper</strong>
          <a href="{{ route('admin.wallpaper') }}" class="btn btn-sm btn-primary">Back</a>
      </div>
      <div class="card-body">
          <div class="example">
              @include('admin.wallpaper.create-form')
          </div>
      </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script>
      document.addEventListener('DOMContentLoaded', function () {
          const form = document.querySelector('form');
          const errorContainer = document.createElement('div');
          errorContainer.classList.add('alert', 'alert-danger');
          form.appendChild(errorContainer);

          form.addEventListener('submit', function (event) {
              event.preventDefault();
              errorContainer.innerHTML = ''; // Clear previous errors

              const formData = new FormData(form);

              axios.post('{{ route('admin.wallpaper.store') }}', formData)
                  .then(response => {
                      console.log(response.data.message); // Success message
                      console.log(response.data.wallpaper); // Newly created wallpaper data
                      window.location.href = '{{ route('admin.wallpaper') }}';
                  })
                  .catch(error => {
                      if (error.response) {
                          console.log('Error status:', error.response.status); // HTTP status code
                          console.log('Errors from server:', error.response.data.errors); // Validation errors

                          // Display errors to the user
                          if (error.response.data.errors) {
                              for (const [field, messages] of Object.entries(error.response.data.errors)) {
                                  messages.forEach(message => {
                                      const errorItem = document.createElement('p');
                                      errorItem.textContent = message;
                                      errorContainer.appendChild(errorItem);
                                  });
                              }
                          } else if (error.response.data.error) {
                              const errorItem = document.createElement('p');
                              errorItem.textContent = error.response.data.error;
                              errorContainer.appendChild(errorItem);
                          }
                      } else if (error.request) {
                          console.log('Request made but no response received:', error.request);
                      } else {
                          console.log('Error setting up request:', error.message);
                      }
                  });
          });
      });
  </script>
</x-app-layout> --}}

