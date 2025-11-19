@extends('layouts.instructor')

@section('content')
   <div class="db-content">
      <div class="container">
        <div id="courseForm" class="bs-stepper">
          <div class="row">
            <div class="offset-lg-1 col-lg-10 col-md-12 col-12">

              <div class=" mt-5">
                <form action="{{ route('instructor.quiz.update', $quiz->id) }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <!-- Content one -->
                  <div id="" class="" aria-labelledby="courseFormtrigger1">
                    <!-- Card -->
                    <div class="card mb-3">
                      <div class="card-header border-bottom px-4 py-3">
                        <h4 class="mb-0">Create Quiz For Course</h4>
                      </div>
                      <!-- Card body -->
                      <div class="card-body">
                        <div class="mb-3">
                          <label for="addCourseTitle" class="form-label">Course Title</label>
                          <input id="addCourseTitle" name="title" value="{{ $quiz->title }}" class="form-control" type="text"
                            placeholder="Quiz Title " required/>
                          <small>Write a 60 character course title.</small>
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="addCourseCategory">List Of Course</label>
                          <select name="course_id" id="course_id" class="form-select" required>
                            <option value="">-- Choose Course --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ $quiz->course_id == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                            @endforeach
                        </select>
                        </div>

                        <div class="mb-3">
                          <label for="url" class="form-label">Duration</label>
                          <input id="url" name="duration" class="form-control" value="{{ $quiz->duration }}" required type="number"
                            placeholder="Duration" />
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
        <path d="M8 1H32C35.866 1 39 4.13401 39 8V32C39 35.866 35.866 39 32 39H8C4.13401 39 1 35.866 1 32V8C1 4.13401 4.13401 1 8 1Z" />
    </svg>
</div>
    






{{-- <div class="container d-flex align-center justify-center-center">
        <h2>Edit Quiz</h2>


        <form action="{{ route('instructor.quiz.update', $quiz->id) }}" method="POST">
            @csrf

            <!-- Quiz Info -->
            <div class="mb-3 mt-5">
                <label for="course_id" class="form-label">Select Course</label>
                <select name="course_id" id="course_id" class="form-select" required>
                    <option value="">-- Choose Course --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ $quiz->course_id == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Quiz Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ $quiz->title }}" required>
            </div>

            <div class="mb-3">
                <label for="duration" class="form-label">Duration (minutes)</label>
                <input type="number" name="duration" id="duration" class="form-control" value="{{ $quiz->duration }}" min="1">
            </div>

            <!-- Dynamic Questions -->
            <h4>Quiz Questions</h4>
            <div id="questions-container"></div>

            <button type="submit" class="btn btn-secondary my-3">Update Quiz</button>
        </form>
    </div> --}}

@endsection