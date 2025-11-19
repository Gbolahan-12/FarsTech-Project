
<!doctype html>
<html lang="en">
  
<head>
    <link rel="stylesheet" href="{{ asset('assets/libs/flatpickr/dist/flatpickr.min.css') }}" />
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

    <link rel="canonical" href="admin-dashboard.html" />
    <title> Fars | Admin | Dashboard</title>
     <style>
      .copied::after{
        content: 'copied';
        display: flex;

      }
    </style>
  </head>

  <body>
    <x-AlertComponent />

    <!-- Wrapper -->
    <div id="db-wrapper">
      <!-- navbar vertical -->
      <!-- Sidebar -->
      
      @include('includes.admin-app.sidebar')
    
      <!-- Page Content -->
      <main id="page-content">
      <div class="header">
      <!-- navbar -->
          @include('includes.admin-app.navbar')
      </div>

        <!-- Page Header -->
        <!-- Container fluid -->

        <section class="container-fluid p-4">
            @yield('content')
          
        </section>


      </main>
    </div>

    <!-- Script -->

    <!-- Libs JS -->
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



  // Search functionality for students

  const search = document.querySelector('.search');
const studentCards = document.querySelectorAll('.student-card');

search.addEventListener('keydown', function () {
    const searchTerm = search.value.toLowerCase();

    studentCards.forEach( card => {
        const name = card.querySelector('.student-name').textContent.toLowerCase();

        if (name.includes(searchTerm)) {
            card.style.display = 'block'; // Show the student
        } else {
            card.style.display = 'none'; // Hide the student

        }
    });
});


// Function to copy referral code to clipboard
function copyRefCode(userId) {
    const codeElement = document.getElementById("ref-code-" + userId);
    const code = codeElement.innerText;
    const message = document.getElementById("copied-message-" + userId);

    navigator.clipboard.writeText(code).then(() => {
        message.style.display = "block";
        setTimeout(() => {
            message.style.display = "none";
        }, 2000);
    });
}



</script>

    <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/chart.js') }}"></script>
    <script src="{{ asset('assets/libs/flatpickr/dist/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/flatpickr.js') }}"></script>
  </body>

</html>

