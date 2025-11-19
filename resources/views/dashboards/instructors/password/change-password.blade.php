@extends('layouts.instructor')

@section('content')
<section class="container-fluid p-4">
<x-AlertComponent/>
          
          
          <div class="py-6 mt-5">
            <!-- row -->
            <div class="row">
              <div class="offset-xl-3 col-xl-6 col-md-12 col-12">
                <!-- card -->
                <div class="card mt-4">
                  <!-- card body -->
                  <div class="card-body p-lg-6">
                    <!-- form -->
                    <form action="{{ route('instructor.submit.password') }}" class="row gx-3 needs-validation" method="POST"  novalidate>
                      @csrf
                      <!-- form group -->
                      <div class="mb-3 col-12">
                        <label class="form-label">
                          Old Password
                          <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="oldPass" class="form-control" placeholder="Enter Old password" required />
                        <div class="invalid-feedback">Please enter your old password.</div>
                      </div>

                      <div class="mb-3 col-12">
                        <label class="form-label">
                          New Password
                          <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="newPass" class="form-control" placeholder="Enter New password" required />
                        <div class="invalid-feedback">Please enter your new password.</div>
                      </div>
                      <div class="col-md-8"></div>
                      <!-- button -->
                      <div class="col-12">
                        <button class="btn btn-primary" type="submit">Submit</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
@endsection