@extends('layouts.instructor')

@section('content')

<div class="db-content">
      <div class="container">
        <div id="courseForm" class="bs-stepper">
          <div class="row">
            <div class="offset-lg-1 col-lg-10 col-md-12 col-12">

              <div class=" mt-5">
                <form action="{{ route('instructor.quiz.add.question.store') }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <!-- Content one -->
                  <div id="" class="" aria-labelledby="courseFormtrigger1">
                    <!-- Card -->
                    <div class="card mb-3">
                      <div class="card-header border-bottom px-4 py-3">
                        <h4 class="mb-0">Create Question</h4>
                      </div>
                      <!-- Card body -->
                      <div class="card-body">
                        <div class="mb-3">
                          <label for="question_text" class="form-label">Question Text</label>
                          <input id="question_text" name="question_text" class="form-control" type="text"
                            placeholder="Type your question here " required/>
                          {{-- <small>Write a 60 character course title.</small> --}}
                        </div>


                        <div class="mb-3">
                          <label class="form-label" for="addCourseCategory">List Of Course</label>
                            <select name="quiz_id" id="quiz_id" class="form-select" required>
                                <option value="">-- Choose Quiz --</option>
                                @foreach($quizzes as $quiz)
                                    <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                          <label for="option_a" class="form-label">Option A</label>
                          <input id="option_a" name="option_a" class="form-control" required type="text"
                            placeholder="Option A" />
                        </div>
                        <div class="mb-3">
                          <label for="option_b" class="form-label">Option B</label>
                          <input id="option_b" name="option_b" class="form-control" required type="text"
                            placeholder="Option B" />
                        </div>
                        <div class="mb-3">
                          <label for="option_c" class="form-label">Option C</label>
                          <input id="option_c" name="option_c" class="form-control" required type="text"
                            placeholder="Option C" />
                        </div>
                        <div class="mb-3">
                          <label for="option_d" class="form-label">Option D</label>
                          <input id="option_d" name="option_d" class="form-control" required type="text"
                            placeholder="Option D" />
                        </div>
                        <div class="mb-3">
                          <label for="correct_option" class="form-label">Correct Option</label>
                          <input id="correct_option" name="correct_option" class="form-control" required type="text"
                            placeholder="Correct option" />
                        </div>

                      </div>
                    </div>
                    <!-- Button -->
                    <button class="btn btn-primary" type="submit">Add Question</button>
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
    <h2>Create Question</h2>

    <form action="{{ route('instructor.quiz.add.question.store') }}" method="POST">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>There were some errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Question Info -->
        <div class="mb-3 mt-5">
            <label for="quiz_id" class="form-label">Select Quiz</label>
            <select name="quiz_id" id="quiz_id" class="form-select" required>
                <option value="">-- Choose Quiz --</option>
                @foreach($quizzes as $quiz)
                    <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="question_text" class="form-label">Question Text</label>
            <input type="text" name="question_text" id="question_text" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="option_a" class="form-label">Option A</label>
            <input type="text" name="option_a" id="option_a" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="option_b" class="form-label">Option B</label>
            <input type="text" name="option_b" id="option_b" class="form-control" required> 
        </div>
        <div class="mb-3">
            <label for="option_c" class="form-label">Option C</label>
            <input type="text" name="option_c" id="option_c" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="option_d" class="form-label">Option D</label>
            <input type="text" name="option_d" id="option_d" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="correct_answer" class="form-label">Correct Answer</label>
            <input type="text" name="correct_option" id="correct_answer" class="form-control" required>
        </div>

        

        <button type="submit" class="btn btn-secondary my-3">Create Question</button>
    </form> --}}

@endsection