@extends('layouts.admin')

@section('content')

<div class="row">
            <!-- Page Header -->
            <div class="col-lg-12 col-md-12 col-12">
              <div class="border-bottom pb-3 mb-3 d-flex justify-content-between align-items-center">
                <div class="d-flex flex-column gap-1">
                  <h1 class="mb-0 h2 fw-bold">
                    Instructor
                    <span class="fs-5">({{ $instructors->total() }})</span>
                  </h1>
                  <!-- Breadcrumb  -->
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a href="admin-dashboard.html">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item"><a href="#">User</a></li>
                      <li class="breadcrumb-item active" aria-current="page">Instructor</li>
                    </ol>
                  </nav>
                </div>
                <div class="nav btn-group" role="tablist">
                  {{-- <button class="btn btn-outline-secondary active" data-bs-toggle="tab" data-bs-target="#tabPaneGrid" role="tab" aria-controls="tabPaneGrid" aria-selected="true">
                    <span class="fe fe-grid"></span>
                  </button> --}}
                  <button class="btn btn-outline-secondary active" data-bs-toggle="tab" data-bs-target="#tabPaneList" role="tab" aria-controls="tabPaneList" aria-selected="true">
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
                <!-- Tab pane -->
                {{-- <div class="tab-pane fade show active" id="tabPaneGrid" role="tabpanel" aria-labelledby="tabPaneGrid">
                  <div class="mb-4">
                    <input type="search" class="form-control searchi" placeholder="Search Instructor" />
                  </div>
                  <div class="row gy-4">

                    @foreach ($instructors as $instructor)
                    <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                      <!-- Card -->
                      <div class="card instructor-card">
                        <!-- Card body -->
                        <div class="card-body d-flex flex-column gap-4">
                          <div class="text-center d-flex flex-column align-items-center gap-3">
                            @php
                              $imagePath = optional($instructor->profile)->image
                                  ? asset($instructor->profile->image)
                                  : asset('images/default-profile.jpeg');
                          @endphp

                            <img src="{{ asset($imagePath ) }}" class="rounded-circle avatar-xl" alt="" />
                            <div>
                              <h4 class="mb-0 instructor-name">{{ $instructor->name }}</h4>
                              <p class="mb-0">Web Developer, Designer</p>
                            </div>
                          </div>
                          <div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                              <span>Students</span>
                              <span class="text-dark">50,274</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                              <span>Instructor Rating</span>
                              <span class="text-warning">
                                4.5
                                <span>
                                  <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-warning" viewBox="0 0 16 16">
                                    <path
                                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                  </svg>
                                </span>
                              </span>
                            </div>
                            <div class="d-flex justify-content-between pt-2">
                              <span>Courses</span>
                              <span class="text-dark">12</span>
                            </div>
                          </div>
                          <div class="col-lg-12 d-block">
                      <form action="{{ route('users.destroy', $instructor->id) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                      </form>

                    </div>
                        </div>
                      </div>
                    </div>

                        
                    @endforeach
                  </div>
                </div> --}}
                <!-- tab pane -->
                <div class="tab-pane fade show active" id="tabPaneList" role="tabpanel" aria-labelledby="tabPaneList">
                  <!-- card -->
                  <div class="card">
                    <!-- card header -->
                    <div class="card-header">
                      <input type="search" class="form-control search" placeholder="Search Instructor" />
                    </div>
                    <!-- table -->
                    <div class="table-responsive">
                      <table class="table mb-0 text-nowrap table-hover table-centered">
                        <thead class="table-light">
                          <tr>
                            <th>Profile pics</th>
                            <th>Name</th>
                            <th>Joined</th>
                            <th>Status</th>
                            {{-- <th>Rating</th> --}}

                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($instructors as $instructor)

                          <tr class="student-card">
                            <td>
                              <div class="d-flex align-items-center flex-row gap-2">
                                @php
                              $imagePath = optional($instructor->profile)->image
                                  ? asset($instructor->profile->image)
                                  : asset('images/default-profile.jpeg');
                          @endphp


                                
                                <img src="{{ asset($imagePath ) }}" alt="" class="rounded-circle avatar-md" />
                              </div>
                            </td>
                            <td>
                              
                              <div class="d-flex align-items-center flex-row gap-2">
                                <h5 class="mb-0 student-name">{{ $instructor->name }}</h5>
                              </div>
                            </td>
                            <td>{{ $instructor->created_at->locale('en')->isoFormat('LL') }}</td>
                            <td>
                              @if ($instructor->status === 'suspended')
                              <span class="badge bg-danger">Suspended</span>
                              @elseif ($instructor->status === 'active')
                              <span class="badge bg-success">Active</span>
                              @else 
                              <span class="badge bg-secondary">Inactive</span>
                                
                              @endif
                            </td>
                            {{-- <td>
                              4.5
                              <span class="fs-6 align-top">
                                <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="currentColor" class="bi bi-star-fill text-secondary" viewBox="0 0 16 16">
                                  <path
                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                </svg>
                              </span>
                            </td> --}}

                            <td>
                              <div class="hstack gap-4">
                                <form action="{{ route('users.destroy', $instructor->id) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                              <button type="submit" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" data-placement="top" title="Delete" onclick="return confirm('Are you sure?')"><i class="fe fe-trash"></i></button>
                          {{-- <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button> --}}
                      </form>
                                <span class="dropdown dropstart">
                                  <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button" data-bs-toggle="dropdown" data-bs-offset="-20,20" aria-expanded="false">
                                    <i class="fe fe-more-vertical"></i>
                                  </a>
                                  <span class="dropdown-menu">
                                    <span class="dropdown-header">Settings</span>
                                    <a class="dropdown-item" href="{{ route('users.suspend', $instructor->id) }}">
                                      {{-- <i class="fe fe-edit dropdown-item-icon"></i> --}}
                                      Suspend
                                    </a>
                                    <a class="dropdown-item" href="{{ route('users.activate', $instructor->id) }}">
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
                      <!-- Pagination -->
                      <div class="card-footer">
                        <nav aria-label="Page navigation example">
                          {{ $instructors->links('pagination::bootstrap-5') }}
                       </nav>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
@endsection
