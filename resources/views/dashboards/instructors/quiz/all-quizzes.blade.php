@extends('layouts.instructor')

@section('content')


    <div class="db-content">
        <div class="container mb-4">
            <div class="row mb-5">
                <div class="col-12">
                    <div class="d-flex flex-row align-items-center justify-content-between">
                        <h3 class="mb-0">Quizzes</h3>
                        <a href="{{ route('instructor.create.quiz') }}" class="btn btn-primary d-flex flex-row gap-2">
                            <span>Add New Quiz</span>
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-plus-circle-fill" viewBox="0 0 16 16">
                                    <path
                                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3z">
                                    </path>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <!-- Card -->
                    <div class="card mb-4">
                        <!-- Card body -->
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-centered text-nowrap">
                                    <tbody>
                                        @foreach ($quizzes as $quiz)

                                            <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <!-- quiz img -->
                                                    <a href="#"><img src="{{ $quiz->course->image }}"
                                                            alt="course" class="rounded img-4by3-lg" /></a>
                                                    <!-- quiz content -->
                                                    <div class="ms-3">
                                                        <h4 class="mb-2"><a href="instructor-quiz-details.html"
                                                                class="text-inherit">{{$quiz->title}}</a></h4>
                                                        <div>
                                                            <span>
                                                                <span class="me-2 align-middle"><i
                                                                        class="fe fe-list"></i></span>
                                                                {{ $quiz->questions->count() }} Questions
                                                            </span>
                                                            <span class="ms-2">
                                                                <span class="me-2 align-middle"><i
                                                                        class="fe fe-clock"></i></span>
                                                                {{ $quiz->duration }} Minutes
                                                            </span>
                                                            <a href="instructor-quiz-result.html" class="ms-2 text-body">
                                                                <span class="me-2 align-middle"><i
                                                                        class="fe fe-file-text"></i></span>
                                                                {{ $quiz->course->title }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="{{ route('instructor.quiz.add.question') }}">
                                                <button class="btn btn-secondary"> Add Question</button>
                                                    
                                                </a>
                                            </td>
                                            <td>
                                                <span class="dropdown dropstart">
                                                    <a
                                                    class="btn-icon btn btn-ghost btn-sm rounded-circle"
                                                    href="#"
                                                    role="button"
                                                    id="courseDropdown"
                                                    data-bs-toggle="dropdown"
                                                    data-bs-offset="-20,20"
                                                    aria-expanded="false">
                                                    <i class="fe fe-more-vertical"></i>
                                                    </a>
                                                    <span class="dropdown-menu" aria-labelledby="courseDropdown">
                                                        <span class="dropdown-header">Setting</span>
                                                        <a class="dropdown-item" href="{{ route('instructor.quiz.edit', $quiz->id) }}">
                                                            <i class="fe fe-edit dropdown-item-icon"></i>
                                                            Edit
                                                        </a>
                                                        <a class="dropdown-item" onclick="return confirm('Are you sure you want to delete this question?')" href="{{ route('instructor.quiz.delete', $quiz->id) }}">
                                                            <i class="fe fe-trash dropdown-item-icon"></i>
                                                            Remove
                                                        </a>
                                                        <a class="dropdown-item" href="{{ route('instructor.quiz.questions', $quiz->id) }}">
                                                            <i class="fe fe-eye dropdown-item-icon"></i>
                                                            See Questions
                                                        </a>
                                                    </span>
                                                </span>
                                                <!-- icon -->
                                                {{-- <div class="text-center">
                                                    <a href="#" class="text-inherit"><i class="fe fe-settings"></i></a>
                                                    <a href="#" class="ms-2 link-danger"><i class="fe fe-trash-2"></i></a>
                                                </div> --}}
                                            </td>
                                        </tr>

                                        @endforeach
                                        
                                    </tbody>
                                </table>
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
            <path
                d="M8 1H32C35.866 1 39 4.13401 39 8V32C39 35.866 35.866 39 32 39H8C4.13401 39 1 35.866 1 32V8C1 4.13401 4.13401 1 8 1Z" />
        </svg>
    </div>



@endsection