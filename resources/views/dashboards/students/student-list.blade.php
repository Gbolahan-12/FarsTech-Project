@extends('layouts.admin')

@section('content')

  <div class="row">
    <div class="col-lg-12 col-md-12 col-12">
    <!-- Page Header -->
    <div class="border-bottom pb-3 mb-3 d-flex justify-content-between align-items-center">
      <div class="d-flex flex-column gap-1">
      <h1 class="mb-0 h2 fw-bold">
        Students
        <span class="fs-5"></span>
      </h1>
      <!-- Breadcrumb  -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="admin-dashboard.html">Dashboard</a>
        </li>
        <li class="breadcrumb-item"><a href="#">User</a></li>
        <li class="breadcrumb-item active" aria-current="page">Students</li>
        </ol>
      </nav>
      </div>

      {{-- Debug Info --}}


      <div class="nav btn-group" role="tablist">
      {{-- <button class="btn btn-outline-secondary active" data-bs-toggle="tab" data-bs-target="#tabPaneGrid"
        role="tab" aria-controls="tabPaneGrid" aria-selected="true">
        <span class="fe fe-grid"></span>
      </button> --}}
      <button class="btn btn-outline-secondary active" data-bs-toggle="tab" data-bs-target="#tabPaneList" role="tab"
        aria-controls="tabPaneList" aria-selected="true">
        <span class="fe fe-list"></span>
      </button>
      </div>
    </div>
    </div>
  </div>
  <div class="row">
    <div class="col-lg-12 col-md-12 col-12">
    <!-- Tab -->
    <div class="tab-content">
      <!-- Tab Pane -->
      {{-- <div class="tab-pane fade show active" id="tabPaneGrid" role="tabpanel" aria-labelledby="tabPaneGrid">
      <div class="mb-4">
        <input type="search" class="form-control search" placeholder="Search Students Name" />
      </div>
      <div class="row gy-4">
        @foreach ($students as $student )
        <div class="col-xl-3 col-lg-6 col-md-6 col-12">
        @php
        $imagePath = optional($student->profile)->image
        ? asset($student->profile->image)
        : asset('images/default-profile.jpeg');
        @endphp
        <!-- Card -->
        <div class="card student-card">
          <!-- Card body -->
          <div class="card-body d-flex flex-column gap-6">
          <div class="text-center d-flex flex-column align-items-center gap-3">
            <div class="position-relative">
            <img src="{{ $imagePath }}" class="rounded-circle avatar-xl" class="rounded-circle avatar-xl"
              alt="Profile Picture" />
            <a href="#" class="position-absolute mt-8 ms-n5">
              <span class="status bg-success"></span>
            </a>
            </div>
            <div>
            <h4 class="mb-0 student-name">{{ $student->name }}</h4>
            <p class="mb-0">
              <i class="fe fe-map-pin me-1 fs-6"></i>
              United States
            </p>
            </div>
          </div>
          <div>
            <div class="d-flex justify-content-between border-bottom py-2">
            <span>Payments</span>
            <span class="text-dark">$5,274</span>
            </div>
            <div class="d-flex justify-content-between gap-6 border-bottom py-2">
            <span>Joined at</span>
            <span>{{ $student->created_at }}</span>
            </div>
            <div class="d-flex justify-content-between pt-2">
            <span>Courses</span>
            <span class="text-dark">12</span>
            </div>
          </div>
          <form action="{{ route('users.destroy', $student->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"
            title="Delete">Delete</button>
          </form>

          </div>
        </div>
        </div>

        @endforeach
      </div>
      </div> --}}
      <!-- Tab Pane -->
      <div class="tab-pane fade show active" id="tabPaneList" role="tabpanel" aria-labelledby="tabPaneList">
      <!-- Card -->
      <div class="card">
        <!-- Card Header -->
        {{-- <div class="card-header">
        <input type="search" class="form-control search" placeholder="Search Students" />
        </div> --}}
        <div class="row my-4  mx-3 gx-3 align-items-center">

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
            {{-- <button class="btn btn-outline-secondary active btn-icon" data-bs-toggle="tab" data-bs-target="#tabPaneGrid" role="tab" aria-selected="true">
                <span class="fe fe-grid"></span>
            </button> --}}
            <button class="btn btn-outline-secondary active btn-icon" data-bs-toggle="tab" data-bs-target="#tabPaneList" role="tab" aria-selected="false">
                <span class="fe fe-list"></span>
            </button>
        </div>
    </div>

</div>
        <!-- Table -->
        <div class="table-responsive">
        <table class="table mb-0 text-nowrap table-hover table-centered">
          <thead class="table-light">
          <tr>
            <th>Profile pics</th>
            <th>Name</th>
            <th>Joined At</th>
            <th>Phone No</th>
            <th>Student code</th>
            <th>Matric No</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
          </thead>
          <tbody>

          @foreach ($students as $student)

          <tr class="student-card">
            <td class="">
            <div class="d-flex align-items-center flex-row gap-2">
            @php
          $imagePath = optional($student->profile)->image
          ? asset($student->profile->image)
          : asset('images/default-profile.jpeg');
          @endphp
            <div class="position-relative">
            <img src="{{ asset($imagePath)}}" alt="" class="rounded-circle avatar-md" />
            <a href="#" class="position-absolute mt-5 ms-n4">
              <span class="status bg-success"></span>
            </a>
            </div>
            </td>
            <td>
            <div class="d-flex align-items-center flex-row gap-2">
            <a href="#" class="position-absolute mt-5 ms-n4">
            <span class="status bg-success"></span>
            </a>
            </div>
            <h5 class="mb-0 student-name">{{ $student->name }}</h5>
          </div>
          </td>
          <td>{{ $student->created_at->format('M/d/Y') }}</td>
          <td>{{ $student->profile->phone ?? 'N/A' }}</td>
          <td class="ref-code" id="ref-code-{{ $student->id }}" onclick="copyRefCode('{{ $student->id }}')"
          data-code="{{ $student->profile->code ?? '' }}" style="cursor: pointer;" title="Click to copy">
          {{ $student->profile->code ?? '' }}
          <div id="copied-message-{{ $student->id }}" style="display: none; color: green; margin-bottom: 4px;">
          Copied!
          </div>
          </td>
          <td>{{ $student->matric_number ?? 'N/A' }}</td>
          <td>
          @if ($student->status === 'suspended')
        <span class="badge bg-danger">Suspended</span>
        @elseif ($student->status === 'active')
        <span class="badge bg-success">Active</span>
        @else
        <span class="badge bg-secondary">Inactive</span>

        @endif

          <td>
          <div class="hstack gap-4">
          <form action="{{ route('users.destroy', $student->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          {{-- <a class="fe fe-mail btn btn-primary btn-sm" data-bs-toggle="tooltip" data-placement="top"
            title="Message"></a> --}}
          <button type="submit" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" data-placement="top"
            title="Delete" onclick="return confirm('Are you sure?')"><i class="fe fe-trash"></i></button>
          </form>
          <span class="dropdown dropstart">
          <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button" data-bs-toggle="dropdown"
            data-bs-offset="-20,20" aria-expanded="false">
            <i class="fe fe-more-vertical"></i>
          </a>
          <span class="dropdown-menu">
            <span class="dropdown-header">Settings</span>
            <a class="dropdown-item" href="{{ route('users.suspend', $student->id) }}">
            {{-- <i class="fe fe-edit dropdown-item-icon"></i> --}}
            Suspend
            </a>
            <a class="dropdown-item" href="{{ route('users.activate', $student->id) }}">
            {{-- <i class="fe fe-trash dropdown-item-icon"></i> --}}
            Activate
            </a>
          </span>
          </span>
          </div>
          </td>
          </tr>
        @endforeach
        </tbody>
        </table>
        <div class="card-footer">
        <nav aria-label="Page navigation example">
          {{ $students->links('pagination::bootstrap-5') }}
        </nav>
        </div>
      </div>
      </div>
    </div>
    </div>
  </div>
  {{-- </div> --}}
@endsection