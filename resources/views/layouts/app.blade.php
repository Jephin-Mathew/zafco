<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        
        <meta charset="utf-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
 		 <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
 
 
        <title>{{ config('app.name', 'Laravel') }}</title>
  <link rel="icon" type="image/x-icon" href="/favicon.ico">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        

 <link rel="stylesheet" href="/assets/admin/vendors/simplebar/css/simplebar.css">
    <link rel="stylesheet" href="/assets/admin/css/vendors/simplebar.css">
    <!-- Main styles for this application-->
    <link href="/assets/admin/css/style.css" rel="stylesheet">
    
    <!-- We use those styles to show code examples, you should remove them in your application.-->
    <link href="/assets/admin/vendors/@coreui/chartjs/css/coreui-chartjs.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.css" />
    
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        
    </head>
    <body>
    @include('layouts.sidebar')
    
       <div class="wrapper d-flex flex-column min-vh-100 bg-light">
            @include('layouts.navigation')

            <!-- Page Content -->
<main>
                <div class="body flex-grow-1 px-3">
        <div class="container-lg">            
                {{ $slot }}
                </div>
                </div>
            </main>
        </div>
        
            <script src="/assets/admin/js/jquery.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.min.js"></script>
        
         <!-- CoreUI and necessary plugins-->
    <script src="/assets/admin/vendors/@coreui/coreui/js/coreui.bundle.min.js"></script>
    <script src="/assets/admin/vendors/simplebar/js/simplebar.min.js"></script>
    <!-- Plugins and scripts required by this view-->
   <!-- 
    <script src="/assets/admin/vendors/chart.js/js/chart.min.js"></script>
    <script src="/assets/admin/vendors/@coreui/chartjs/js/coreui-chartjs.js"></script>
     -->
     <script src="/assets/admin/vendors/@coreui/utils/js/coreui-utils.js"></script>
   <!--  <script src="/assets/admin/js/main.js"></script>
    --> 
    
<script src="/assets/admin/vendors/ckeditor/assets/ckeditor.js"></script>

<script src="/assets/admin/js/custom.js"></script>
    	
    
      
    <script>
    </script>
    </body>
</html>


{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/x-icon" href="/favicon.ico">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">

        <!-- Other CSS files -->
        <link rel="stylesheet" href="/assets/admin/vendors/simplebar/css/simplebar.css">
        <link rel="stylesheet" href="/assets/admin/css/vendors/simplebar.css">
        <link href="/assets/admin/css/style.css" rel="stylesheet">
        <link href="/assets/admin/vendors/@coreui/chartjs/css/coreui-chartjs.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.css" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @include('layouts.sidebar')

        <div class="wrapper d-flex flex-column min-vh-100 bg-light">
            @include('layouts.navigation')

            <!-- Page Content -->
            <main>
                <div class="body flex-grow-1 px-3">
                    <div class="container-lg">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>

        <!-- jQuery -->
        <script src="/assets/admin/js/jquery.js"></script>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>

        <!-- Other JS files -->
        <script src="/assets/admin/vendors/@coreui/coreui/js/coreui.bundle.min.js"></script>
        <script src="/assets/admin/vendors/simplebar/js/simplebar.min.js"></script>
        <script src="/assets/admin/vendors/@coreui/utils/js/coreui-utils.js"></script>
        <script src="/assets/admin/vendors/ckeditor/assets/ckeditor.js"></script>
        <script src="/assets/admin/js/custom.js"></script>
    </body>
</html> --}}