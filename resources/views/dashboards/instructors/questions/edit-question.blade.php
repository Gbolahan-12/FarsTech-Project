@extends('layouts.instructor')

@section('content')

<div class="db-content">
      <div class="container">
        <div id="courseForm" class="bs-stepper">
          <div class="row">
            <div class="offset-lg-1 col-lg-10 col-md-12 col-12">

              <div class=" mt-5">
                <form action="{{ route('instructor.quiz.update.question', $question->id) }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <!-- Content one -->
                  <div id="" class="" aria-labelledby="courseFormtrigger1">
                    <!-- Card -->
                    <div class="card mb-3">
                      <div class="card-header border-bottom px-4 py-3">
                        <h4 class="mb-0">Edit Question</h4>
                      </div>
                      <!-- Card body -->
                      <div class="card-body">
                        <div class="mb-3">
                          <label for="question_text" class="form-label">Question Text</label>
                          <input id="question_text" name="question_text" class="form-control" type="text" value="{{ $question->question_text }}"
                            placeholder="Type your question here " required/>
                          {{-- <small>Write a 60 character course title.</small> --}}
                        </div>


                        {{-- <div class="mb-3">
                          <label class="form-label" for="addCourseCategory">List Of Course</label>
                            <select name="quiz_id" id="quiz_id" class="form-select" required>
                                <option value="">-- Choose Quiz --</option>
                                @foreach($quizzes as $quiz)
                                    <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                                @endforeach
                            </select>
                        </div> --}}

                        <div class="mb-3">
                          <label for="option_a" class="form-label">Option A</label>
                          <input id="option_a" name="option_a" class="form-control" required type="text" value="{{ $question->option_a }}"
                            placeholder="Option A" />
                        </div>
                        <div class="mb-3">
                          <label for="option_b" class="form-label">Option B</label>
                          <input id="option_b" name="option_b" class="form-control" required type="text" value="{{ $question->option_b }}"
                            placeholder="Option B" />
                        </div>
                        <div class="mb-3">
                          <label for="option_c" class="form-label">Option C</label>
                          <input id="option_c" name="option_c" class="form-control" required type="text" value="{{ $question->option_c }}"
                            placeholder="Option C" />
                        </div>
                        <div class="mb-3">
                          <label for="option_d" class="form-label">Option D</label>
                          <input id="option_d" name="option_d" class="form-control" required type="text" value="{{ $question->option_d }}"
                            placeholder="Option D" />
                        </div>
                        <div class="mb-3">
                          <label for="correct_option" class="form-label">Correct Option</label>
                          <input id="correct_option" name="correct_option" class="form-control" required type="text" value="{{ $question->correct_option }}"
                            placeholder="Correct option" />
                        </div>

                      </div>
                    </div>
                    <!-- Button -->
                    <button class="btn btn-primary" type="submit">Update Question</button>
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

@endsection