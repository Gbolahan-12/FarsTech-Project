@extends('layouts.student')

@section('content')

<div class="db-content">
      
      <div class="container mb-4">
        <div class="container">
      <div class=" mb-4">
        <div class="row mb-5">
          <div class="col-12">
            <h1 class="h2 mb-0">Account Student</h1>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <!-- Card -->
            <div class="card">
              <!-- Card header -->
              <div class="card-header">
                <h3 class="mb-0">Profile Details</h3>
                <p class="mb-0">You have full control to manage your own account setting.</p>
              </div>
              <!-- Card body -->
              <div class="card-body">
                <div class="d-lg-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center mb-4 mb-lg-0">
                    {{-- <img src="../assets/images/avatar/avatar-1.jpg" id="img-uploaded" class="avatar-xl rounded-circle" alt="avatar" /> --}}
                <img src="{{ $profile && $profile->image ? asset($profile->image) : asset('images/default-profile.jpeg') }}" id="img-uploaded"  class="avatar-xl rounded-circle" alt="avatar">

                    <div class="ms-3">
                      <h4 class="mb-0">Your upload image</h4>
                      {{-- <p class="mb-0">PNG or JPG no bigger than 800px wide and tall.</p> --}}
                    </div>
                  </div>
                  <div>
                    {{-- <a href="#" class="btn btn-outline-secondary btn-sm">Update</a> --}}
                    <a href="{{ route('student.dashboard') }}" class="btn btn-outline-primary btn-sm">Back</a>
                  </div>
                </div>
                <hr class="my-5" />
                <div>
                  <!-- Form -->
                  <form class="row gx-3 needs-validation" method="POST" action="{{ route('profile.update') }}" novalidate  enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3 col-12 col-md-6">
                      
                          <div class="ms-3">
                      <h4 class="mb-0">Choose your profile</h4>
                      <p class="mb-0">PNG or JPG no bigger than 800px wide and tall.</p>
                    </div>

                    </div>
                    <div class="mb-3 col-12 col-md-6 d-flex justify-content-center align-items-end">
                          <div class="icon-shape icon-xxl border rounded position-relative">
                            <span class="position-absolute"><i class="bi bi-image fs-3"></i></span>
                            <input class="form-control border-0 opacity-0"  name="image" type="file" />
                          </div>

                    </div>
                    <!-- First name -->
                    <div class="mb-3 col-12 col-md-6">
                      <label class="form-label" for="first_name">First Name</label>
                      <input type="text" id="profileEditFname" name="first_name" class="form-control" placeholder="First Name" value="{{ old('first_name', $profile->first_name  ?? '') }}" required />
                      <div class="invalid-feedback">Please enter first name.</div>
                    </div>
                    <!-- Last name -->
                    <div class="mb-3 col-12 col-md-6">
                      <label class="form-label" for="last_name">Last Name</label>
                      <input type="text" id="profileEditLname" name="last_name" class="form-control" placeholder="Last Name" value="{{ old('last_name', $profile->last_name  ?? '') }}" required />
                      <div class="invalid-feedback">Please enter last name.</div>
                    </div>
                    <!-- Phone -->
                    <div class="mb-3 col-12 col-md-6">
                      <label class="form-label" for="phone">Phone</label>
                      <input type="text" id="profileEditPhone" name="phone" class="form-control" placeholder="Phone number" value="{{ old('phone', $profile->phone  ?? '') }}" required />
                      <div class="invalid-feedback">Please enter phone number.</div>
                    </div>
                    <!-- Home Address -->
                    <div class="mb-3 col-12 col-md-6">
                      <label class="form-label" for="address">Home address</label>
                      <input class="form-control" type="text" placeholder="Address here" id="homeAddress" value="{{ old('address', $profile->address  ?? '') }}" name="address" />
                      <div class="invalid-feedback">Please choose a address.</div>
                    </div>
                    <div class="col-12">
                      <!-- Button -->
                      <button class="btn btn-primary" type="submit"> {{ $profile ? 'Update Profile' : 'Create Profile' }}</button>
                    </div>
                  </form>
                </div>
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