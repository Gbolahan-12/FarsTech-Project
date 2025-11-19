@extends('layouts.instructor')

@section('content')
  <div class="db-content">
      <div class="container">
        <div id="courseForm" class="bs-stepper">
          <div class="row">
            <div class="offset-lg-1 col-lg-10 col-md-12 col-12">
              <!-- Stepper Button -->
              <div class="bs-stepper-header shadow-sm" role="tablist">
                <div class="step" data-target="#test-l-1">
                  <button type="button" class="step-trigger" role="tab" id="courseFormtrigger1"
                    aria-controls="test-l-1">
                    <span class="bs-stepper-circle">1</span>
                    <span class="bs-stepper-label">Add Course Content</span>
                  </button>
                </div>
              </div>
              @if ($errors->any())
                <div class="alert alert-danger">
                  <ul>
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
                
              @endif
              <!-- Stepper content -->
              <div class="bs-stepper-content mt-5">
                <form action="{{ route('instructor.course.store') }}" method="POST" enctype="multipart/form-data">
                  @csrf

                  @php
                  $user = Auth::user();
                  @endphp
                  <input type="hidden" name="user_id" value="{{ $user->id }}">
                  <!-- Content one -->
                  <div id="test-l-1" role="tabpanel" class="bs-stepper-pane fade" aria-labelledby="courseFormtrigger1">
                    <!-- Card -->
                    <div class="card mb-3">
                      <div class="card-header border-bottom px-4 py-3">
                        <h4 class="mb-0">Add Course Content</h4>
                      </div>
                      <!-- Card body -->
                      <div class="card-body">
                        <div class="mb-3">
                          <label for="addCourseTitle" class="form-label">Course Title</label>
                          <input id="addCourseTitle" name="title" class="form-control" type="text"
                            placeholder="Course Title " required/>
                          <small>Write a 60 character course title.</small>
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="addCourseCategory">List Of Course</label>
                          <select class="form-select" data-choices="" id="addCourseCategory" name="course_id">
                            @foreach ($courses as $course)
                              <option value="{{ $course->id }}">{{ $course->title }}</option>
                                
                            @endforeach
                            
                          </select>
                        </div>
                        <div class="mb-3" >
                          <label class="form-label">Course Description</label>
                          <textarea name="description" id="" class="form-control" required></textarea>
                          <small>A brief summary of your courses.</small>
                        </div>
                        <div class="mb-3">
                          <label for="url" class="form-label">Course Url</label>
                          <input id="url" name="course_url" class="form-control" required type="text"
                            placeholder="Course Url " />
                        </div>
                      </div>
                    </div>
                    <!-- Button -->
                    <button class="btn btn-primary" type="submit">Add Content</button>
                  </div>
                </form>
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

  <!-- Modal -->
  <div class="modal fade" id="addSectionModal" tabindex="-1" role="dialog" aria-labelledby="addSectionModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="addSectionModalLabel">Add New Section</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input class="form-control mb-3" type="text" placeholder="Add new section " />
          <button class="btn btn-primary" type="Button">Add New Section</button>
          <button class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal -->

  <!-- Modal -->
  <div class="modal fade" id="addLectureModal" tabindex="-1" role="dialog" aria-labelledby="addLectureModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="addLectureModalLabel">Add New Lecture</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <label for="CourseAddLecture" class="form-label">Add lecture</label>
          <input class="form-control mb-3" type="text" placeholder="Add new lecture " id="CourseAddLecture"
            name="CourseAddLecture" />
          <button class="btn btn-primary" type="Button">Add New Lecture</button>
          <button class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="addSectionModal" tabindex="-1" role="dialog" aria-labelledby="addSectionModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="addSectionModalLabel">Add New Section</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input class="form-control mb-3" type="text" placeholder="Add new section " />
          <button class="btn btn-primary" type="Button">Add New Section</button>
          <button class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>
        </div>
      </div>
    </div>
  </div>

@endsection