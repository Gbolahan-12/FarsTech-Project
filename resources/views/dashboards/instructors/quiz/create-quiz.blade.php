@extends('layouts.instructor')


@section('content')

  <div class="db-content">
    <div class="container">
    <div id="courseForm" class="bs-stepper">
      <div class="row">
      <div class="offset-lg-1 col-lg-10 col-md-12 col-12">

        <div class=" mt-5">
        <form action="{{ route('instructor.quizzes.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <!-- Content one -->
          <div id="" class="" aria-labelledby="courseFormtrigger1">
          <!-- Card -->
          <div class="card mb-3">
            <div class="card-header border-bottom px-4 py-3">
            <h4 class="mb-0">Create Quiz For Course</h4>
            @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
            @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
            </ul>
          </div>
        @endif

            </div>
            <!-- Card body -->
            <div class="card-body">
            <div class="mb-3">
              <label for="addCourseTitle" class="form-label">Quiz Title</label>
              <input id="addCourseTitle" name="title" class="form-control" type="text" placeholder="Quiz Title "
              required />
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

            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <input id="description" name="description" class="form-control" required type="text"
              placeholder="Quiz Description" />
            </div>
            <div class="mb-3">
              <label for="duration" class="form-label">Duration</label>
              <input id="duration" name="duration" class="form-control" required type="number"
              placeholder="Duration" />
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Quiz Level</label>
              <select class="form-select" data-choices="" id="addCourseCategory" name="level">
              <option value="medium">Medium</option>
              <option value="hard">Hard</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="due_date" class="form-label">Due Date</label>
              <input type="datetime-local" class="form-control" id="dueDate" name="due_date" />

            </div>
            </div>
          </div>
          <!-- Button -->
          <button class="btn btn-primary" type="submit">Create Quiz</button>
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
    <path
      d="M8 1H32C35.866 1 39 4.13401 39 8V32C39 35.866 35.866 39 32 39H8C4.13401 39 1 35.866 1 32V8C1 4.13401 4.13401 1 8 1Z" />
    </svg>
  </div>

@endsection