@extends('layouts.instructor')

@section('content')

    <div class="db-content">
      <div class="container mb-4">
        <div class="row mb-5">
          <div class="col-12">
            <div>
              <h1 class="h2 mb-0">My Students</h1>
            </div>
          </div>
        </div>
<div class="row mb-4 gx-3 align-items-center">

    <!-- Filter Course Form -->
    <div class="col-md-6 col-lg-4 col-sm-2 d-flex">
        <form  method="GET" class="d-flex w-100">
            <select class="form-select me-2" name="filter">
                <option value="">Filter Course</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->title }}">{{ $course->title }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
        </form>
    </div>

    <!-- Search Form -->
    <div class="col-md-6 col-lg-5 d-flex">
        <form  method="GET" class="d-flex w-100">
            <input type="search" name="filter" class="form-control me-2" placeholder="Search by name or course">
            <button type="submit" class="btn btn-outline-secondary">Search</button>
        </form>
    </div>

    <!-- View Toggle Buttons -->
    <div class="col-lg-3 d-flex justify-content-lg-end justify-content-start mt-3 mt-lg-0">
        <div class="btn-group" role="tablist">
            <button class="btn btn-outline-secondary active btn-icon" data-bs-toggle="tab" data-bs-target="#tabPaneGrid" role="tab" aria-selected="true">
                <span class="fe fe-grid"></span>
            </button>
            <button class="btn btn-outline-secondary btn-icon" data-bs-toggle="tab" data-bs-target="#tabPaneList" role="tab" aria-selected="false">
                <span class="fe fe-list"></span>
            </button>
        </div>
    </div>

</div>


        {{-- <div class="row mb-5 gap-2 gap-md-0">
          <div class="col-md-6 col-lg-3">
            <!-- Form -->
            <form>
              <select class="form-select" data-choices="" name="filter">
                            <option value="">Filter Course</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->title }}">{{ $course->title }}</option>
                            @endforeach
                          </select>
            
          </div>
              <input type="search" class="form-control col-sm" name="filter" placeholder="Search by name or course" />

          <!-- Button -->
          <div class="col-md-4 col-12">
            <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filter</button>

          </div>
          </form>
          <!-- Nav -->
          <div class="col-md-2">
            <div class="d-flex justify-content-lg-end">
              <div class="nav btn-group flex-nowrap" role="tablist">
                <button class="btn btn-outline-secondary active btn-icon" data-bs-toggle="tab" data-bs-target="#tabPaneGrid" role="tab" aria-controls="tabPaneGrid" aria-selected="true">
                  <span class="fe fe-grid"></span>
                </button>
                <button class="btn btn-outline-secondary btn-icon" data-bs-toggle="tab" data-bs-target="#tabPaneList" role="tab" aria-controls="tabPaneList" aria-selected="false">
                  <span class="fe fe-list"></span>
                </button>
              </div>
            </div>
          </div>
        </div> --}}

        {{-- <div class="row align-items-center mb-5 gy-2">
  <!-- Filter Form -->
  <form class="col-12 col-lg-10 d-flex flex-wrap gap-2 gap-md-3" action="">
    <!-- Course Dropdown -->
    <div class="col-12 col-md-4 col-lg-3">
      <select class="form-select" name="courses">
        <option value="">Filter Course</option>
        @foreach ($courses as $course)
          <option value="{{ $course->title }}">{{ $course->title }}</option>
        @endforeach
      </select>
    </div>

    <!-- Search Input -->
    <div class="col-12 col-md-5 col-lg-5">
      <input type="search" class="form-control" name="filter" placeholder="Search by name or course">
    </div>

    <!-- Filter Button -->
    <div class="col-12 col-md-3 col-lg-2">
      <button type="submit" class="btn btn-outline-secondary w-100">Filter</button>
    </div>
  </form>

  <!-- View Toggle (Grid/List) -->
  <div class="col-12 col-lg-2">
    <div class="d-flex justify-content-lg-end justify-content-start">
      <div class="btn-group" role="tablist">
        <button class="btn btn-outline-secondary active btn-icon" data-bs-toggle="tab" data-bs-target="#tabPaneGrid" role="tab" aria-selected="true">
          <span class="fe fe-grid"></span>
        </button>
        <button class="btn btn-outline-secondary btn-icon" data-bs-toggle="tab" data-bs-target="#tabPaneList" role="tab" aria-selected="false">
          <span class="fe fe-list"></span>
        </button>
      </div>
    </div>
  </div>
      </div> --}}

        <div class="row">
          <div class="col-12">
            <!-- Tab content -->
            <div class="tab-content">
              <div class="tab-pane fade show active pb-4" id="tabPaneGrid" role="tabpanel" aria-labelledby="tabPaneGrid">
                <div class="row">
            @foreach ($users as $user)
                <div class="col-lg-4 col-md-6 col-12">
                    
                                @php
                        $imagePath = optional($user->profile)->image
                        ? asset($user->profile->image)
                        : asset('images/default-profile.jpeg')
                        @endphp
                    <!-- Card -->
                    <div class="card mb-4">
                      <!-- Card body -->
                      <div class="card-body">
                        <div class="text-center">
                          <img src="{{ asset($imagePath) }}" class="rounded-circle avatar-xl mb-3" alt="avatar" />
                          <h4 class="mb-1">{{$user->name}}</h4>
                          <p class="mb-0">
                            @php
                            $getAddress = optional($user->profile)->address 
                            ? $user->profile->address
                            : 'No Address'
                            @endphp
                            <i class="fe fe-map-pin me-1"></i>
                            {{ $getAddress }}
                          </p>
                          <a href="#" class="btn btn-sm btn-outline-secondary mt-3">Message</a>
                        </div>
                        <div class="d-flex justify-content-between border-bottom py-2 mt-4 fs-6">
                          <span>Enrolled</span>
                          <span class="text-dark">{{$user->created_at->format('d,m,Y')}}</span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 fs-6">
                          <span>Progress</span>
                          <span class="text-success">0%</span>
                        </div>
                      </div>
                    </div>
                  </div>

                        
                @endforeach
                </div>
                <div class="pt-2 pb-4">
                    <nav aria-label="Page navigation example">
                      {{ $users->links('pagination::bootstrap-5') }}
                    </nav>
                  </div>
              </div>
              <!-- Tab pane -->
              <div class="tab-pane fade" id="tabPaneList" role="tabpanel" aria-labelledby="tabPaneList">
                <div class="card">
                  <!-- Table -->
                  <div class="table-responsive">
                    <table class="table table-hover table-centered">
                      <thead class="table-light">
                        <tr>
                          <th>Name</th>
                          <th>Enrolled</th>
                          <th>Course</th>
                          <th>Q/A</th>
                          <th>Locations</th>
                          <th>Message</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($users as $user)
                        
                            <tr>
                          <td>
                            <div class="d-flex align-items-center">
                                @php
                        $imagePath = optional($user->profile)->image
                        ? asset($user->profile->image)
                        : asset('images/default-profile.jpeg')
                        @endphp
                              <img src="{{ asset($imagePath) }}" alt="" class="rounded-circle avatar-md me-2" />
                              <h5 class="mb-0">{{$user->name}}</h5>
                            </div>
                          </td>
                          <td>{{$user->created_at->format('d,m,Y')}}</td>
                          <td>@foreach ($courses as $course)
                            @if ($course->payments->where('user_id', $user->id)->count() < 1)
                            {{-- <span class="badge bg-success">No course</span> --}}
                            @else
                            <span class="badge bg-secondary">{{ $course->title }}</span>
                            @endif
                            
                          @endforeach</td>
                          <td>0</td>
                          <td>
                            <span class="fs-6">
                              @php
                            $getAddress = optional($user->profile)->address 
                            ? $user->profile->address
                            : 'No Address'
                            @endphp
                              <i class="fe fe-map-pin me-1"></i>
                              {{ $getAddress }}
                            </span>
                          </td>
                          <td class="pe-0 align-middle border-top-0">
                            <a href="#" class="btn btn-outline-secondary btn-sm">Message</a>
                          </td>
                        </tr>
                        @endforeach
                        
                      </tbody>
                    </table>
                  </div>
                  <div class="pt-2 pb-4">
                    <nav aria-label="Page navigation example">
                      {{ $users->links('pagination::bootstrap-5') }}
                    </nav>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Scroll top -->
    <div class="btn-scroll-top">
    <svg class="progress-square svg-content" width="100%" height="100%" viewBox="0 0 40 40">
        <path d="M8 1H32C35.866 1 39 4.13401 39 8V32C39 35.866 35.866 39 32 39H8C4.13401 39 1 35.866 1 32V8C1 4.13401 4.13401 1 8 1Z" />
    </svg>
</div>

@endsection