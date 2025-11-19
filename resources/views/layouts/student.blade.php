<!doctype html>
<html lang="en">
  
<head>
    <link rel="stylesheet" href="{{ asset('assets/libs/tiny-slider/dist/tiny-slider.css') }}" />
    <!-- Required meta tags -->
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />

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

    <link rel="canonical" href="dashboard-student.html" />
    <link rel="stylesheet" href="{{ asset('assets/libs/bs-stepper/dist/css/bs-stepper.min.css') }}" />

    <title>Fars | Student | Dashboard</title>
   
  </head>

  <body>
    <x-AlertComponent />
    
    <!-- Sidebar -->
    @include('includes.student-app.sidebar')
    <!-- Sidebar -->

    @include('includes.student-app.navbar')

    <section class="container-fluid p-4">
            @yield('content')
          
        </section>

    <!-- Scripts -->
    <!-- Libs JS -->

@yield('scripts') 

<script src="{{ asset('assets/libs/%40popperjs/core/dist/umd/popper.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/dist/simplebar.min.js') }}"></script>

<!-- Theme JS -->
<script src="{{ asset('assets/js/theme.min.js') }}"></script>
<script>
     const alert = document.querySelector('.toast');

  if(alert){
      setTimeout(() => {
        alert.remove();
      }, 3000);

  }

  function updatePrice() {
        const onlinePrice = document.getElementById('online_price').value;
        const physicalPrice = document.getElementById('physical_price').value;
        const selected = document.querySelector('input[name="class_type"]:checked').value;

        const priceDisplay = document.getElementById('display_price');
        priceDisplay.textContent = selected === 'online' ? onlinePrice : physicalPrice;
    }

    // Default to Online class
    // window.addEventListener('DOMContentLoaded', () => {
    //     document.querySelector('input[name="class_type"][value="online"]').checked = true;
    //     updatePrice();
    // });
</script>
    <script src="{{ asset('assets/libs/bs-stepper/dist/js/bs-stepper.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/beStepper.js') }}"></script>
    <script src="{{ asset('assets/libs/tiny-slider/dist/min/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/tnsSlider.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/chart.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/navbar-nav.js') }}"></script>
  </body>

</html>










