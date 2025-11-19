@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-lg-12 col-md-12 col-12">
    <!-- Page Header -->
    <div class="border-bottom pb-3 mb-3 d-flex justify-content-between align-items-center">
      <div class="d-flex flex-column gap-1">
      <h1 class="mb-0 h2 fw-bold">
        Admins
        <span class="fs-5"></span>
      </h1>
      <!-- Breadcrumb  -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="admin-dashboard.html">Dashboard</a>
        </li>
        <li class="breadcrumb-item"><a href="#">User</a></li>
        <li class="breadcrumb-item active" aria-current="page">Admin</li>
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
      <div class="tab-pane fade show active" id="tabPaneList" role="tabpanel" aria-labelledby="tabPaneList">
      <!-- Card -->
      <div class="card">
        <!-- Card Header -->
        <div class="card-header">
        <div class="input-group mb-3">
          <input type="search" class="form-control" name="search" placeholder=""
            aria-label="Recipient’s username" value="{{ request('search') }}" aria-describedby="button-addon2">
          <a href="{{ route('admin.dashboard.create.view') }}" class="btn btn-outline-primary" id="button-addon2">Add Admin</a>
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
            <th>Status</th>
            <th>Action</th>
          </tr>
          </thead>
          <tbody>

          @foreach ($admins as $admin)

          <tr class="student-card">
            <td class="">
            <div class="d-flex align-items-center flex-row gap-2">
            @php
          $imagePath = optional($admin->profile)->image
          ? asset($admin->profile->image)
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
            <h5 class="mb-0 student-name">{{ $admin->name }}</h5>
          </div>
          </td>
          <td>{{ $admin->created_at->format('M/d/Y') }}</td>
          {{-- <td class="ref-code" id="ref-code-{{ $admin->id }}" onclick="copyRefCode('{{ $admin->id }}')"
          data-code="{{ $admin->profile->code ?? '' }}" style="cursor: pointer;" title="Click to copy">
          {{ $admin->profile->code ?? '' }}
          <div id="copied-message-{{ $admin->id }}" style="display: none; color: green; margin-bottom: 4px;">
          Copied!
          </div>
          </td> --}}
          {{-- <td>{{ $admin->matric_number ?? 'N/A' }}</td> --}}
          <td>
          @if ($admin->status === 'suspended')
        <span class="badge bg-danger">Suspended</span>
        @elseif ($admin->status === 'active')
        <span class="badge bg-success">Active</span>
        @else
        <span class="badge bg-secondary">Inactive</span>

        @endif

          <td>
          <div class="hstack gap-4">
          {{-- <form action="{{ route('users.destroy', $admin->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <a class="fe fe-mail btn btn-primary btn-sm" data-bs-toggle="tooltip" data-placement="top"
            title="Message"></a>
          <button type="submit" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" data-placement="top"
            title="Delete" onclick="return confirm('Are you sure?')"><i class="fe fe-trash"></i></button>
          </form> --}}
          <span class="dropdown dropstart">
          <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button" data-bs-toggle="dropdown"
            data-bs-offset="-20,20" aria-expanded="false">
            <i class="fe fe-more-vertical"></i>
          </a>
          <span class="dropdown-menu">
            <span class="dropdown-header">Settings</span>
            <a class="dropdown-item" href="{{ route('users.suspend', $admin->id) }}">
            {{-- <i class="fe fe-edit dropdown-item-icon"></i> --}}
            Suspend
            </a>
            <a class="dropdown-item" href="{{ route('users.activate', $admin->id) }}">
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
          {{ $admins->links('pagination::bootstrap-5') }}
        </nav>
        </div>
      </div>
      </div>
    </div>
    </div>
  </div>

@endsection