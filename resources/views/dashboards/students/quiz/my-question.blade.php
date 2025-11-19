@extends('layouts.student')

@section('content')

<div class="db-content">
      <div class="container mb-4">
        <div class="row mb-6">
          <div class="col-12">
            <div class="d-flex flex-row align-items-center justify-content-between">
              <h1 class="h2 mb-0">Quizzes</h1>

              <a href="#!" class="btn btn-primary d-flex flex-row gap-2">
                <span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-stars" viewBox="0 0 16 16">
                    <path
                      d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z" />
                  </svg>
                </span>
                <span>Upgrade</span>
              </a>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <div class="d-flex flex-row align-items-center justify-content-between mb-4">
              <h2 class="mb-0">React Quiz</h2>

              <a href="#!" class="btn btn-dark">Stop Quiz</a>
            </div>
            <div id="courseForm" class="bs-stepper">
              <!-- Stepper Button -->

              <!-- Stepper content -->
              {{-- If there's is any question at all --}}
              @if($quiz == null || $course === null || $questions->isEmpty())
                  <div class="alert alert-warning" role="alert">
                      <strong>No questions available for this quiz.</strong> Please contact your instructor.
                  </div>
              @else
              <div class="bs-stepper-content">
                  <div role="tablist">
                    @foreach ($questions as $question)
                        <div class="step" data-target="#test-l-{{ $question->id }}">
                          <div class="step-trigger visually-hidden" role="tab" id="courseFormtrigger{{ $question->id }}" aria-controls="test-l-{{ $question->id }}"></div>
                        </div>
                    @endforeach
                  
                </div>
                <form action="{{ route('submit.quiz') }}" method="POST">
                    @csrf
                  <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                  <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                  <!-- Content xone -->
                  @foreach ($questions as $question)
                      <div id="test-l-{{ $question->id }}" role="tabpanel" class="bs-stepper-pane fade">
                    <div class="card">
                      <!-- Card body -->
                      <div class="card-body d-flex flex-column gap-5">
                        <!-- quiz -->
                        <div class="d-flex flex-md-row flex-column justify-content-between align-items-md-center gap-1 gap-md-0">
                          <h3 class="mb-0"><a href="#" class="text-inherit">{{$quiz->title}}</a></h3>
                          <div>
                            <span class="text-danger">
                              <i class="fe fe-clock me-1 align-middle"></i>
                              00:{{ $quiz->duration }}:00
                            </span>
                          </div>
                        </div>
                        <div class="d-flex flex-column gap-2">
                          <!-- text -->
                          <div class="d-flex justify-content-between">
                            <span>Exam Progress:</span>
                            <span>Question {{ $loop->iteration }} out of {{$questions->count()}}</span>
                          </div>
                          <!-- progress bar -->
                          <div class="">
                            <div class="progress" style="height: 6px">
                              <div class="progress-bar bg-success" role="progressbar" style="width: {{$loop->iteration * 20}}%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                          </div>
                        </div>
                        <!-- text -->
                        <div class="d-flex flex-column gap-4">
                          <div class="d-flex flex-column gap-1">
                            <span class="fw-semibold text-secondary">Question {{ $loop->iteration }}</span>
                            <h3 class="mb-0">{{$question->question_text}}</h3>
                          </div>
                          <div class="d-flex flex-column gap-4">
                            <!-- list group -->
                            <div class="list-group">
                              <div class="list-group-item list-group-item-action" aria-current="true">
                                <!-- form check -->
                                <div class="form-check">
                                  <input type="hidden" name="question_id[{{ $question->id }}]" value="{{ $question->id }}">
                                  <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="a" id="question-{{ $question->id }}-option-a" required/>
                                  <label class="form-check-label stretched-link" for="question-{{ $question->id }}-option-a">{{$question->option_a}}</label>
                                </div>
                              </div>
                              <!-- list group -->
                              <div class="list-group-item list-group-item-action">
                                <!-- form check -->
                                <div class="form-check">
                                  <input type="hidden" name="question_id[{{ $question->id }}]" value="{{ $question->id }}">
                                  <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="b" id="question-{{ $question->id }}-option-b" required />
                                  <label class="form-check-label stretched-link" for="question-{{ $question->id }}-option-b">{{$question->option_b}}</label>
                                </div>
                              </div>
                              <!-- list group -->
                              <div class="list-group-item list-group-item-action">
                                <!-- form check -->
                                <div class="form-check">
                                  <input type="hidden" name="question_id[{{ $question->id }}]" value="{{ $question->id }}">
                                  <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="c" id="question-{{ $question->id }}-option-c" required />
                                  <label class="form-check-label stretched-link" for="question-{{ $question->id }}-option-c">{{$question->option_c}}</label>
                                </div>
                              </div>
                              <!-- list group -->
                              <div class="list-group-item list-group-item-action">
                                <!-- form check -->
                                <div class="form-check">
                                  <input type="hidden" name="question_id[{{ $question->id }}]" value="{{ $question->id }}">
                                  <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="d" id="question-{{ $question->id }}-option-d" required />
                                  <label class="form-check-label stretched-link" for="question-{{ $question->id }}-option-d">{{$question->option_d}}</label>
                                </div>
                              </div>
                            </div>
                            <!-- Button -->
                            <div class="d-flex justify-content-between">
                                @if ($loop->iteration > 1)
                                    <button type="button" class="btn btn-secondary" onclick="courseForm.previous()">
                                        <i class="fe fe-arrow-left"></i> Previous
                                    </button>
                                @else
                                    <div></div>
                                @endif
                                @if (!$loop->last)
                                    <button type="button" class="btn btn-primary" onclick="courseForm.next()">
                                        Next <i class="fe fe-arrow-right"></i>
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-warning">Submit</button>
                                @endif

                            </div>

                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </form>
              </div>
              @endif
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
