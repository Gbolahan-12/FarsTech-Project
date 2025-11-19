@extends('layouts.admin')

@section('content')

<section class="container-fluid p-4">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
              <!-- Page header -->
              <div class="border-bottom pb-3 mb-3 d-flex flex-column flex-lg-row gap-3 align-items-lg-center justify-content-between">
                <div class="d-flex flex-column gap-1">
                  <h1 class="mb-0 h2 fw-bold">Create New Course</h1>
                  <!-- Breadcrumb -->
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a href="admin-dashboard.html">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item active" aria-current="page">Create Course</li>
                    </ol>
                  </nav>
                </div>
                <!-- button -->
                <div>
                  <a href="{{ route('admin.dashboard.course') }}" class="btn btn-primary me-2">Back to Courses</a>
                </div>
              </div>
            </div>
          </div>
          <div class="py-6">
            <!-- row -->
            <div class="row">
              <div class="offset-xl-3 col-xl-6 col-md-12 col-12">
                <!-- card -->
                <div class="card">
                  <!-- card body -->
                  <div class="card-body p-lg-6">
                    <!-- form -->
                    <form action="{{ route('admin.dashboard.course.update', $course->id) }}" class="row gx-3 needs-validation" method="POST" enctype="multipart/form-data" novalidate>
                      @csrf
                      <!-- form group -->
                      <div class="mb-3 col-12">
                        <label class="form-label">
                          Category Name
                          <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" class="form-control" placeholder="Enter category name" value="{{ $course->category->name }}" required />
                        <div class="invalid-feedback">Please enter category name.</div>
                      </div>

                      <div class="mb-3 col-12">
                        <label class="form-label">
                          Course title
                          <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" value="{{ $course->title }}" class="form-control" placeholder="Enter course title" required />
                        <div class="invalid-feedback">Please enter course title.</div>
                      </div>
                      <!-- form group -->
                      <div class="mb-3 col-12">
                        <label class="form-label">Description</label>
                        <input name="description" value="{{ $course->description }}" class="form-control" placeholder="Eg. Online / physical" rows="3" required/>
                        <div class="invalid-feedback">Please enter messages.</div>
                      </div>
                      <!-- form group selling_price -->
                      <div class="mb-3 col-md-6 col-12">
                        <label class="form-label">
                          Selling Price
                          <span class="text-danger">*</span>
                        </label>
                        <div class="input-group me-3">
                          <input class="form-control" value="{{ $course->selling_price }}" name="selling_price" type="text" placeholder="Selling price" aria-describedby="basic-addon2" />

                          {{-- <span class="input-group-text" id="basic-addon2"><i class="fe fe-calendar"></i></span> --}}
                        </div>
                      </div>
                      <!-- form group cost price -->
                      <div class="mb-3 col-md-6 col-12">
                        <label class="form-label">
                          Cost Price
                          <span class="text-danger">*</span>
                        </label>
                        <div class="input-group me-3">
                          <input class="form-control " value="{{ $course->cost_price }}" name="cost_price" type="text" placeholder="Cost price" aria-describedby="basic-addon3" />

                          {{-- <span class="input-group-text" id="basic-addon3"><i class="fe fe-calendar"></i></span> --}}
                        </div>
                      </div>

                      <div class="col-md-3 col-12 mb-4">
                        <div>
                          <!-- course logo -->
                          <h5 class="mb-3">Course Logo</h5>
                          <div class="icon-shape icon-xxl border rounded position-relative">
                            <span class="position-absolute"><i class="bi bi-image fs-3"></i></span>
                            <input class="form-control border-0 opacity-0" value="{{ $course->image }}" name="image" type="file" />
                          </div>
                        </div>
                      </div>
                      <div class="col-12 mb-4">
                        <h5 class="mb-3">Cover Image</h5>

                        <div id="my-dropzon" class="dropzone mt-4 border-dashed rounded-2 min-h-0"></div>
                      </div>
                      <div class="col-md-8"></div>
                      <!-- button -->
                      <div class="col-12">
                        <button class="btn btn-primary" type="submit">Submit</button>
                        {{-- <button type="button" class="btn btn-outline-primary ms-2" data-bs-dismiss="offcanvas" aria-label="Close">Close</button> --}}
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

@endsection