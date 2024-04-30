<!DOCTYPE html>
<html lang="en">
  <head>
    <base href="/">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Zafco Admin Panel</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="assets/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
	<link rel="stylesheet" href="/assets/admin/vendors/simplebar/css/simplebar.css">
    <link rel="stylesheet" href="/assets/admin/css/vendors/simplebar.css">
    <!-- Main styles for this application-->
    <link href="/assets/admin/css/style.css" rel="stylesheet">
    <!-- We use those styles to show code examples, you should remove them in your application.-->
  </head>
  <body>
      @yield('mainContent')
  </body>
  </html>
  
  