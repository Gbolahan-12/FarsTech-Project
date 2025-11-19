<div class="position-relative mt-2">
  <nav class="navbar navbar-expand-lg sidenav sidenav-navbar">
    <!-- Menu -->
    <a class="d-xl-none d-lg-none d-block text-inherit fw-bold" href="#">Menu</a>
    <!-- Button -->

    <button
      class="navbar-toggler d-lg-none icon-shape icon-sm rounded bg-primary text-light"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#sidenavNavbar"
      aria-controls="sidenavNavbar"
      aria-expanded="false"
      aria-label="Toggle navigation">
      <span class="fe fe-menu"></span>
    </button>

    <!-- Collapse -->
    <div class="collapse navbar-collapse" id="sidenavNavbar">
      <div class="navbar-nav flex-column mt-4 mt-lg-0 d-flex flex-column gap-3">
        <ul class="list-unstyled mb-0">
          <!-- Nav item -->

          <li class="nav-item">
            <a class="nav-link" href="{{ route('student.dashboard') }}">
              <i class="fe fe-home nav-icon"></i>
              Dashboard
            </a>
          </li>
          <!-- Nav item -->
          <li class="nav-item">
            <a class="nav-link" href="{{ route('course.content') }}">
              <i class="fe fe-award nav-icon"></i>
              My Learning
            </a>
          </li>
          <!-- Nav item -->
          <li class="nav-item">
            <a class="nav-link" href="#">
              <i class="fe fe-edit nav-icon"></i>
              My Projects
            </a>
          </li>
          <!-- Nav item -->
          <li class="nav-item nav-collapse">
            <a class="nav-sub-link" data-bs-toggle="collapse" href="#collapseExample">
              <i class="fe fe-help-circle nav-icon"></i>
              My Quiz
            </a>
            <div class="collapse" id="collapseExample">
              <ul class="list-unstyled py-2 px-4">
                {{-- <li class="nav-item">
                  <a class="nav-link" href="#">Quiz</a>
                </li> --}}
                <li class="nav-item">
                  <a class="nav-link" href="#">My Quiz</a>
                </li>

                <li class="nav-item">
                  <a class="nav-link" href="{{ route('student.quiz.view') }}">Quiz Single</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{ route('quiz.result') }}">Quiz Result</a>
                </li>
              </ul>
            </div>
          </li>
          <!-- Nav item -->
          {{-- <li class="nav-item nav-collapse">
            <a class="nav-sub-link" data-bs-toggle="collapse" href="#collapseCertificat">
              <i class="fe fe-file-text nav-icon"></i>
              Certificate
            </a>
            <div class="collapse py-2 px-4" id="collapseCertificat">
              <ul class="list-unstyled">
                <li class="nav-item">
                  <a class="nav-link" href="#">Certificate</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#">My Certificate</a>
                </li>
              </ul>
            </div>
          </li>
          <!-- Nav item -->
          <li class="nav-item">
            <a class="nav-link" href="#">
              <i class="fe fe-calendar nav-icon"></i>
              Subscription
            </a>
          </li>
          <!-- Nav item -->
          <li class="nav-item">
            <a class="nav-link" href="#">
              <i class="fe fe-info nav-icon"></i>
              Billing Info
            </a>
          </li>
          <!-- Nav item -->
          <li class="nav-item">
            <a class="nav-link" href="#">
              <i class="fe fe-credit-card nav-icon"></i>
              Payment
            </a>
          </li>
          <!-- Nav item -->
          <li class="nav-item">
            <a class="nav-link" href="#">
              <i class="fe fe-file nav-icon"></i>
              Invoice
            </a>
          </li> --}}
        </ul>
        <!-- Navbar header -->
        <div class="d-flex flex-column gap-1">
          <span class="navbar-header">Learn</span>
          <ul class="list-unstyled mb-0">
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-youtube nav-icon"></i>
                All Courses
              </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-trending-up nav-icon"></i>
                Learning path
              </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-edit nav-icon"></i>
                Projects
              </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-credit-card nav-icon"></i>
                Quizzes
              </a>
            </li>
          </ul>
        </div>
        <!-- Navbar header -->
        <div class="d-flex flex-column gap-1">
          <span class="navbar-header">Account Settings</span>
          <ul class="list-unstyled mb-0">
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="{{ route('profile.edit') }}">
                <i class="fe fe-settings nav-icon"></i>
                Edit Profile
              </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="{{ route('student.change.password') }}">
                <i class="fe fe-unlock nav-icon"></i>
                Change Password
              </a>
            </li>
            <!-- Nav item -->
            {{-- <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-user nav-icon"></i>
                Security
              </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-refresh-cw nav-icon"></i>
                Social Profiles
              </a>
            </li> --}}
            <!-- Nav item -->
            {{-- <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-bell nav-icon"></i>
                Notifications
              </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-lock nav-icon"></i>
                Profile Privacy
              </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-trash nav-icon"></i>
                Delete Profile
              </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-user nav-icon"></i>
                Linked Accounts
              </a>
            </li> --}}
            <!-- Nav item -->
            <li class="nav-item">

                <form method="GET" action="{{ route('logout') }}">
                    @csrf
                    {{-- <button type="submit">Logout</button> --}}
                    <a class="nav-link" type="submit" href="{{ route('logout') }}">
                    <i class="fe fe-power me-2"></i>
                    Sign Out
                    </a>
                </form> 
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>
</div>