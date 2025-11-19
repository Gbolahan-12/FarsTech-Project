<!doctype html>
<html lang="en">
  
<head>
  <link rel="stylesheet" href="{{ asset('assets/libs/quill/dist/quill.snow.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/libs/glightbox/dist/css/glightbox.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/libs/bs-stepper/dist/css/bs-stepper.min.css') }}" />
    <!-- Required meta tags -->
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/brand/logo/change.jpg') }}" />
<!-- Favicon icon-->
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/brand/logo/change.jpg') }}" />

<!-- darkmode js -->
<script src="{{ asset('assets/js/vendors/darkMode.js') }}"></script>

<!-- Libs CSS -->
<link href="{{ asset('assets/fonts/feather/feather.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />

<!-- Theme CSS -->
<link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}">

    <link rel="canonical" href="dashboard-instructor.html" />
     <link href="{{ asset('assets/libs/%40yaireo/tagify/dist/tagify.css') }}" rel="stylesheet " />
    <link href="{{ asset('assets/libs/dragula/dist/dragula.min.css') }}" rel="stylesheet " />
    <link rel="stylesheet" href="{{ asset('assets/libs/tiny-slider/dist/tiny-slider.css') }}" />
    <title>Fars | Instructor| Dashboard</title>
  </head>

  <body>
    <x-AlertComponent />

   @include('includes.instructor-app.sidebar')

   @include('includes.instructor-app.navbar')



    
    <section class="container-fluid p-2">
        @yield('content')
    </section>

     <!-- Scripts -->

  <script src="{{ asset('assets/libs/file-upload-with-preview/dist/file-upload-with-preview.iife.js') }}"></script>
  <script src="{{ asset('assets/libs/%40yaireo/tagify/dist/tagify.js') }}"></script>

    <!-- Libs JS -->
<script src="{{ asset('assets/libs/%40popperjs/core/dist/umd/popper.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/dist/simplebar.min.js') }}"></script>

<!-- Theme JS -->
<script src="{{ asset('assets/js/theme.min.js') }}"></script>

  <script src="{{ asset('assets/libs/quill/dist/quill.js') }}"></script>
  <script src="{{ asset('assets/js/vendors/editor.js') }}"></script>
  <script src="{{ asset('assets/libs/dragula/dist/dragula.min.js') }}"></script>

  <script src="{{ asset('assets/libs/bs-stepper/dist/js/bs-stepper.min.js') }}"></script>
  <script src="{{ asset('assets/js/vendors/beStepper.js') }}"></script>
  <script src="{{ asset('assets/js/vendors/customDragula.js') }}"></script>

  <script src="{{ asset('assets/js/vendors/file-upload.js') }}"></script>
  <script src="{{ asset('assets/libs/glightbox/dist/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/js/vendors/glight.js') }}"></script>
  <script src="{{ asset('assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>

  <script src="{{ asset('assets/js/vendors/choice.js') }}"></script>

    <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/chart.js') }}"></script>
    <script>
      
  const alert = document.querySelector('.toast');

  if(alert){
      setTimeout(() => {
        alert.remove();
      }, 3000);

  }
</script>

    <script src="{{ asset('assets/js/vendors/navbar-nav.js') }}"></script>
  </body>

</html>



















