@extends('layouts.admin')

@section('content')

  <div class="row">
    <div class="col-lg-12 col-md-12 col-12">
    <!-- Page Header -->
    <div class="border-bottom pb-3 mb-3 d-flex justify-content-between align-items-center">
      <div class="d-flex flex-column gap-1">
      <h1 class="mb-0 h2 fw-bold">
        Payments
        <span class="fs-5">( {{ $payments->total() }} )</span>
      </h1>
      <!-- Breadcrumb  -->
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="#">Dashboard</a>
        </li>
        <li class="breadcrumb-item"><a href="#">User</a></li>
        <li class="breadcrumb-item active" aria-current="page">Payments</li>
        </ol>
      </nav>
      </div>

      {{-- Debug Info --}}


      <div class="nav btn-group" role="tablist">
      {{-- <button class="btn btn-outline-secondary " data-bs-toggle="tab" data-bs-target="#tabPaneGrid" role="tab"
        aria-controls="tabPaneGrid" aria-selected="false">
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
      <div class="tab-pane show active" id="tabPaneList" role="tabpanel" aria-labelledby="tabPaneList">
      <!-- Card -->
      <div class="card">
        <form action="{{ route('admin.user.payments') }}" method="get">
        <div class="card-header">
          <div class="input-group mb-3">
          <input type="search" class="form-control" name="search" placeholder="Search by ref-code, status and id"
            aria-label="Recipient’s username" value="{{ request('search') }}" aria-describedby="button-addon2">
          <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Search</button>
          </div>
          {{-- <input type="search" class="form-control search" name="search"
          placeholder="Search by ref-code, status and id" />
          <button type="submit">search</button> --}}
        </div>
        </form>
        <!-- Table -->
        <div class="table-responsive">
        <table class="table mb-0 text-nowrap table-hover table-centered">
          <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>User Name</th>
            <th>Course Title</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Ref Code</th>
            <th>Class type</th>
            <th>Paid At</th>
            <th>Action</th>
          </tr>
          </thead>
          <tbody>

          @foreach ($payments as $payment)

          <tr class="student-cardt">
          <td>
          <div class="d-flex align-items-center flex-row gap-2">
            <a href="#" class="position-absolute mt-5 ms-n4">
            <span class="status bg-success"></span>
            </a>
          </div>
          <h5 class="mb-0 student-namet">{{ $payment->id }}</h5>
        </div>
        </td>
        <td>{{ $payment->user->name ?? 'N/A' }}</td>
        <td>{{ $payment->course->title }}</td>
        <td>{{$payment->amount}}</td>
        <td>{{ $payment->status }}</td>
        <td>{{ $payment->ref }}</td>
        <td>{{ $payment->class_type }}</td>
        <td>{{ $payment->paid_at}}</td>

        <td>
        <div class="hstack gap-4">
          <form action="{{ route('users.destroy', $payment->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <a href="#" class="fe fe-mail" data-bs-toggle="tooltip" data-placement="top" title="Message"></a>
          <a href="#" data-bs-toggle="tooltip" data-placement="top" title="Delete"
          onclick="return confirm('Are you sure?')"><i class="fe fe-trash"></i></a>
          </form>
          <span class="dropdown dropstart">
          <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button" data-bs-toggle="dropdown"
          data-bs-offset="-20,20" aria-expanded="false">
          <i class="fe fe-more-vertical"></i>
          </a>
          <span class="dropdown-menu">
          <span class="dropdown-header">Settings</span>
          <a class="dropdown-item" href="#">
          <i class="fe fe-edit dropdown-item-icon"></i>
          Edit
          </a>
          <a class="dropdown-item" href="#">
          <i class="fe fe-trash dropdown-item-icon"></i>
          Remove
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
          {{ $payments->appends(request()->query())->links('pagination::bootstrap-5') }}

        </nav>
        </div>
      </div>
      </div>

    </div>


    </div>
  </div>
  {{-- </div> --}}
@endsection