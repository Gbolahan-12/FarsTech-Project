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
            <a class="nav-link" href="{{ route('instructor.dashboard') }}">
              <i class="fe fe-home nav-icon"></i>
            My Dashboard
            </a>
          </li>
          {{-- <li class="nav-item">
            <a class="nav-link" href="instructor-courses.html">
              <i class="fe fe-book nav-icon"></i>
            My Courses
            </a>
          </li> --}}
          {{-- <li class="nav-item">
            <a class="nav-link" href="instructor-reviews.html">
              <i class="fe fe-star nav-icon"></i>
           Reviews
            </a>
          </li> --}}
          {{-- <li class="nav-item">
            <a class="nav-link" href="instructor-earning.html">
              <i class="fe fe-pie-chart nav-icon"></i>
              Earnings
            </a>
          </li> --}}
          {{-- <li class="nav-item">
            <a class="nav-link" href="instructor-order.html">
              <i class="fe fe-shopping-bag nav-icon"></i>
              Orders
            </a>
          </li> --}}
          <li class="nav-item">
            <a class="nav-link" href="{{ route('instructor.users') }}">
              <i class="fe fe-users nav-icon"></i>
              Students
            </a>
          </li>
          {{-- <li class="nav-item">
            <a class="nav-link" href="instructor-payouts.html">
              <i class="fe fe-dollar-sign nav-icon"></i>
              Payouts
            </a>
          </li> --}}
          <li class="nav-item">
            <a class="nav-link" href="{{ route('all.quiz') }}">
              <i class="fe fe-help-circle nav-icon"></i>
              Quiz
            </a>
          </li>
        <li class="nav-item">
          <a class="nav-link  collapsed " href="#" data-bs-toggle="collapse" data-bs-target="#navCourses" aria-expanded="false" aria-controls="navCourses">
            <i class="nav-icon fe fe-book me-2"></i>
            Courses
          </a>
          <div id="navCourses" class="collapse " data-bs-parent="#sideNavbar">
            <ul class="nav flex-column">
              <li class="nav-item">
                <a class="nav-link " href="{{ route('instructor.dashboard.courses') }}">All Courses</a>
              </li>
              <li class="nav-item">
                <a class="nav-link " href="{{ route('content.lists') }}">Courses Contents</a>
              </li>
              <li class="nav-item">
                <a class="nav-link " href="{{ route('instructor.course.create') }}">Create Content</a>
              </li>
            </ul>
          </div>
        </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('instructor.create.quiz') }}">
              <i class="fe fe-help-circle nav-icon"></i>
              Create Quiz
            </a>
          </li>
        </ul>
        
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
            {{-- <li class="nav-item">
              <a class="nav-link" href="security.html">
                <i class="fe fe-user nav-icon"></i>
                Security
              </a>
            </li> --}}
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-refresh-cw nav-icon"></i>
                Social Profiles
              </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="fe fe-bell nav-icon"></i>
                Notifications
              </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <a class="nav-link" href="{{ route('instructor.change.password') }}">
                <i class="fe fe-unlock nav-icon"></i>
                Change Password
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
            </li>
            <!-- Nav item -->
            <li class="nav-item">
              <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a class="nav-link" href="{{ route('logout') }}">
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