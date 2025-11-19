@extends('layouts.student')

@section('content')
  <div class="db-content">
      <div class="container mb-4">
        {{-- <div class="row mb-5">
          <div class="col-xl-8 offset-xl-2 col-lg-10 offset-lg-1 col-12">
            <div>
              <h1 class="mb-0 h2">Quiz - Sample results</h1>
              <p class="mb-0">These sample results represent what you'll see for each candidate when they submit their test.</p>
            </div>
          </div>
        </div> --}}
        <div class="row mb-5">
          <div class="col-xl-8 offset-xl-2 col-lg-10 offset-lg-1 col-12">
            <div class="bg-white border rounded">
              <div class="row">
                <div class="col-md-4 col-12">
                  <div class="d-flex flex-column border-end-md border-bottom border-bottom-md-0 gap-1 p-3">
                    <h3 class="mb-0">{{$correctCount}}</h3>
                    <span class="fw-medium text-success">Correct Answers</span>
                  </div>
                </div>
                <div class="col-md-4 col-12">
                  <div class="d-flex flex-column border-end-md border-bottom border-bottom-md-0 gap-1 p-3">
                    <h3 class="mb-0">{{$wrongCount}}</h3>
                    <span class="fw-medium text-danger">Incorrect Answers</span>
                  </div>
                </div>
                <div class="col-md-4 col-12">
                  <div class="d-flex flex-column gap-1 p-3">
                    <h3 class="mb-0 text-success">{{$totalScore}}%</h3>
                    <span class="fw-medium">Total score</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-xl-8 offset-xl-2 col-lg-10 offset-lg-1 col-12">
            <div class="row align-items-center mb-4 g-2">
              <div class="col-xl-2 col-6">
                <span>Filter by Result</span>
              </div>
              <div class="col-xl-4 col-md-6 col-6">
                <label class="form-label visually-hidden" for="selectResult">All</label>
                <select class="form-select" data-choices="" name="selectResult" id="selectResult">
                  <option value="All">All</option>
                  <option value="Wrongly Answered">Wrongly Answered</option>
                  <option value="Correctly Answered">Correctly Answered</option>
                  <option value="Unattempted">Unattempted</option>
                  <option value="Not Yet Graded">Not Yet Graded</option>
                </select>
              </div>
            </div>
            {{-- <div class="card mb-4 border-success">
              <!-- Card body -->
              <div class="card-body d-flex flex-column gap-5">
                <!-- quiz -->

                <!-- quiz content -->
                <div class="d-flex align-items-md-center flex-md-row flex-column gap-1 gap-md-0 justify-content-between">
                  <div>
                    <span class="fw-bold text-success">Correct Answer</span>
                  </div>
                  <div class="d-flex flex-row gap-2 align-items-center">
                    <span class="fw-medium">
                      <span class="text-secondary">Time Taken:</span>
                      <span class="text-dark">00:00:05</span>
                    </span>
                    <span class="badge bg-white border text-secondary rounded-pill fw-medium">3/3 Points</span>
                  </div>
                </div>

                <!-- text -->
                <div class="d-flex flex-column gap-4">
                  <div class="d-flex flex-column gap-1">
                    <span class="fw-semibold text-secondary">Question 1</span>
                    <h3 class="mb-0">React is mainly used for building ___.</h3>
                  </div>
                  <!-- list group -->
                  <div class="list-group">
                    <div class="list-group-item list-group-item-action" aria-current="true">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" disabled />
                        <label class="form-check-label stretched-link" for="flexRadioDefault1">Database</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" disabled />
                        <label class="form-check-label stretched-link" for="flexRadioDefault2">Connectivity</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault3" disabled />
                        <label class="form-check-label stretched-link" for="flexRadioDefault3">User interface</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault4" disabled />
                        <label class="form-check-label stretched-link" for="flexRadioDefault4">Design Platform</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div> --}}
            @foreach ($studentSubmissions as $submission)

            <div class="card mb-4 {{ $submission->selected_option === optional($submission->question)->correct_option ? "border-success" : "border-danger" }}">
              <!-- Card body -->
              <div class="card-body d-flex flex-column gap-5">
                <!-- quiz -->

                <!-- quiz content -->
                <div class="d-flex align-items-md-center flex-md-row flex-column gap-1 gap-md-0 justify-content-between">
                  <div>
                    <span class="fw-bold {{ $submission->selected_option === optional($submission->question)->correct_option ? "text-success" : "text-danger" }}">{{ $submission->selected_option === optional($submission->question)->correct_option ? "Correct Answer" : "Incorrect Answer" }} </span>
                  </div>
                  <div class="d-flex flex-row gap-2 align-items-center">
                    {{-- <span class="fw-medium">
                      <span class="text-secondary">Time Taken:</span>
                      <span class="text-dark">00:00:08</span>
                    </span> --}}
                    <span class="badge bg-white border text-secondary rounded-pill fw-medium">{{ $submission->selected_option === optional($submission->question)->correct_option ? "3/3 Points" : "0/3 Points" }}</span>
                  </div>
                </div>

                <!-- text -->
                <div class="d-flex flex-column gap-4">
                  <div class="d-flex flex-column gap-1">
                    <span class="text-secondary fw-semibold">Question {{$loop->iteration}}</span>
                    <h3 class="mb-0">{{$submission->question->question_text}}</h3>
                  </div>
                  <!-- list group -->
                  <div class="list-group">
                    <div class="list-group-item list-group-item-action" aria-current="true">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault5" disabled />
                        <label class="form-check-label stretched-link" for="flexRadioDefault5">
                          {{-- <div class="d-flex flex-row gap-2 align-items-center">
                            {{ $submission->question->option_a }}
                            <span>
                              <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="5677e891">
                                  <path
                                    id="1d6420df"
                                    d="M2.40249 2.85366C2.356 2.80717 2.31913 2.75198 2.29397 2.69124C2.26881 2.6305 2.25586 2.5654 2.25586 2.49966C2.25586 2.43391 2.26881 2.36881 2.29397 2.30807C2.31913 2.24733 2.356 2.19214 2.40249 2.14565C2.44898 2.09917 2.50417 2.06229 2.56491 2.03713C2.62565 2.01197 2.69075 1.99902 2.75649 1.99902C2.82223 1.99902 2.88733 2.01197 2.94807 2.03713C3.00881 2.06229 3.064 2.09917 3.11049 2.14565L8.25649 7.29265L13.4025 2.14565C13.449 2.09917 13.5042 2.06229 13.5649 2.03713C13.6256 2.01197 13.6907 1.99902 13.7565 1.99902C13.8222 1.99902 13.8873 2.01197 13.9481 2.03713C14.0088 2.06229 14.064 2.09917 14.1105 2.14565C14.157 2.19214 14.1939 2.24733 14.219 2.30807C14.2442 2.36881 14.2571 2.43391 14.2571 2.49966C14.2571 2.5654 14.2442 2.6305 14.219 2.69124C14.1939 2.75198 14.157 2.80717 14.1105 2.85366L8.96349 7.99965L14.1105 13.1457C14.157 13.1921 14.1939 13.2473 14.219 13.3081C14.2442 13.3688 14.2571 13.4339 14.2571 13.4997C14.2571 13.5654 14.2442 13.6305 14.219 13.6912C14.1939 13.752 14.157 13.8072 14.1105 13.8537C14.064 13.9001 14.0088 13.937 13.9481 13.9622C13.8873 13.9873 13.8222 14.0003 13.7565 14.0003C13.6907 14.0003 13.6256 13.9873 13.5649 13.9622C13.5042 13.937 13.449 13.9001 13.4025 13.8537L8.25649 8.70665L3.11049 13.8537C3.064 13.9001 3.00881 13.937 2.94807 13.9622C2.88733 13.9873 2.82223 14.0003 2.75649 14.0003C2.69075 14.0003 2.62565 13.9873 2.56491 13.9622C2.50417 13.937 2.44898 13.9001 2.40249 13.8537C2.356 13.8072 2.31913 13.752 2.29397 13.6912C2.26881 13.6305 2.25586 13.5654 2.25586 13.4997C2.25586 13.4339 2.26881 13.3688 2.29397 13.3081C2.31913 13.2473 2.356 13.1921 2.40249 13.1457L7.54949 7.99965L2.40249 2.85366Z"
                                    fill="#E53E3E"></path>
                                </g>
                              </svg>
                            </span>
                            
                          </div> --}}
                          <div class="d-flex flex-row gap-2 align-items-center">
                            {{ $submission->question->option_a }}
                            <span>

                              @if ('a' === $submission->question->correct_option)
                              {{-- <p>  {{ $submission->selected_option  }} and {{$submission->question->correct_option}}</p> --}}
                              <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="918d6180">
                                  <path
                                    id="6b7a15b1"
                                    d="M12.9914 3.96993C13.0596 3.9003 13.1411 3.84498 13.2309 3.80722C13.3208 3.76945 13.4173 3.75 13.5149 3.75C13.6124 3.75 13.7089 3.76945 13.7988 3.80722C13.8887 3.84498 13.9701 3.9003 14.0384 3.96993C14.3244 4.25893 14.3284 4.72593 14.0484 5.01993L8.13535 12.0099C8.06822 12.0837 7.98675 12.1429 7.89593 12.1841C7.80511 12.2252 7.70685 12.2474 7.60716 12.2493C7.50747 12.2511 7.40844 12.2327 7.31614 12.1949C7.22384 12.1572 7.14021 12.1011 7.07035 12.0299L3.47235 8.38393C3.33359 8.24242 3.25586 8.05213 3.25586 7.85393C3.25586 7.65574 3.33359 7.46545 3.47235 7.32393C3.5406 7.2543 3.62205 7.19898 3.71194 7.16122C3.80183 7.12345 3.89835 7.104 3.99585 7.104C4.09335 7.104 4.18987 7.12345 4.27976 7.16122C4.36965 7.19898 4.45111 7.2543 4.51935 7.32393L7.57135 10.4169L12.9714 3.99193L12.9914 3.96993Z"
                                    fill="#38A169"></path>
                                </g>
                              </svg>
                              @else
                              {{-- <p>is incorrect </p> --}}
                              <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="5677e891">
                                  <path
                                    id="1d6420df"
                                    d="M2.40249 2.85366C2.356 2.80717 2.31913 2.75198 2.29397 2.69124C2.26881 2.6305 2.25586 2.5654 2.25586 2.49966C2.25586 2.43391 2.26881 2.36881 2.29397 2.30807C2.31913 2.24733 2.356 2.19214 2.40249 2.14565C2.44898 2.09917 2.50417 2.06229 2.56491 2.03713C2.62565 2.01197 2.69075 1.99902 2.75649 1.99902C2.82223 1.99902 2.88733 2.01197 2.94807 2.03713C3.00881 2.06229 3.064 2.09917 3.11049 2.14565L8.25649 7.29265L13.4025 2.14565C13.449 2.09917 13.5042 2.06229 13.5649 2.03713C13.6256 2.01197 13.6907 1.99902 13.7565 1.99902C13.8222 1.99902 13.8873 2.01197 13.9481 2.03713C14.0088 2.06229 14.064 2.09917 14.1105 2.14565C14.157 2.19214 14.1939 2.24733 14.219 2.30807C14.2442 2.36881 14.2571 2.43391 14.2571 2.49966C14.2571 2.5654 14.2442 2.6305 14.219 2.69124C14.1939 2.75198 14.157 2.80717 14.1105 2.85366L8.96349 7.99965L14.1105 13.1457C14.157 13.1921 14.1939 13.2473 14.219 13.3081C14.2442 13.3688 14.2571 13.4339 14.2571 13.4997C14.2571 13.5654 14.2442 13.6305 14.219 13.6912C14.1939 13.752 14.157 13.8072 14.1105 13.8537C14.064 13.9001 14.0088 13.937 13.9481 13.9622C13.8873 13.9873 13.8222 14.0003 13.7565 14.0003C13.6907 14.0003 13.6256 13.9873 13.5649 13.9622C13.5042 13.937 13.449 13.9001 13.4025 13.8537L8.25649 8.70665L3.11049 13.8537C3.064 13.9001 3.00881 13.937 2.94807 13.9622C2.88733 13.9873 2.82223 14.0003 2.75649 14.0003C2.69075 14.0003 2.62565 13.9873 2.56491 13.9622C2.50417 13.937 2.44898 13.9001 2.40249 13.8537C2.356 13.8072 2.31913 13.752 2.29397 13.6912C2.26881 13.6305 2.25586 13.5654 2.25586 13.4997C2.25586 13.4339 2.26881 13.3688 2.29397 13.3081C2.31913 13.2473 2.356 13.1921 2.40249 13.1457L7.54949 7.99965L2.40249 2.85366Z"
                                    fill="#E53E3E"></path>
                                </g>
                              </svg>
                                
                              @endif
                              
                            </span>
                          </div>
                        </label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault6" disabled />
                        <label class="form-check-label stretched-link" for="flexRadioDefault6">
                          {{-- {{ $submission->question->option_b }} --}}
                          <div class="d-flex flex-row gap-2 align-items-center">
                            {{ $submission->question->option_b }}
                            <span>

                              @if ('b' === $submission->question->correct_option)
                              <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="918d6180">
                                  <path
                                    id="6b7a15b1"
                                    d="M12.9914 3.96993C13.0596 3.9003 13.1411 3.84498 13.2309 3.80722C13.3208 3.76945 13.4173 3.75 13.5149 3.75C13.6124 3.75 13.7089 3.76945 13.7988 3.80722C13.8887 3.84498 13.9701 3.9003 14.0384 3.96993C14.3244 4.25893 14.3284 4.72593 14.0484 5.01993L8.13535 12.0099C8.06822 12.0837 7.98675 12.1429 7.89593 12.1841C7.80511 12.2252 7.70685 12.2474 7.60716 12.2493C7.50747 12.2511 7.40844 12.2327 7.31614 12.1949C7.22384 12.1572 7.14021 12.1011 7.07035 12.0299L3.47235 8.38393C3.33359 8.24242 3.25586 8.05213 3.25586 7.85393C3.25586 7.65574 3.33359 7.46545 3.47235 7.32393C3.5406 7.2543 3.62205 7.19898 3.71194 7.16122C3.80183 7.12345 3.89835 7.104 3.99585 7.104C4.09335 7.104 4.18987 7.12345 4.27976 7.16122C4.36965 7.19898 4.45111 7.2543 4.51935 7.32393L7.57135 10.4169L12.9714 3.99193L12.9914 3.96993Z"
                                    fill="#38A169"></path>
                                </g>
                              </svg>
                              @else
                              <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="5677e891">
                                  <path
                                    id="1d6420df"
                                    d="M2.40249 2.85366C2.356 2.80717 2.31913 2.75198 2.29397 2.69124C2.26881 2.6305 2.25586 2.5654 2.25586 2.49966C2.25586 2.43391 2.26881 2.36881 2.29397 2.30807C2.31913 2.24733 2.356 2.19214 2.40249 2.14565C2.44898 2.09917 2.50417 2.06229 2.56491 2.03713C2.62565 2.01197 2.69075 1.99902 2.75649 1.99902C2.82223 1.99902 2.88733 2.01197 2.94807 2.03713C3.00881 2.06229 3.064 2.09917 3.11049 2.14565L8.25649 7.29265L13.4025 2.14565C13.449 2.09917 13.5042 2.06229 13.5649 2.03713C13.6256 2.01197 13.6907 1.99902 13.7565 1.99902C13.8222 1.99902 13.8873 2.01197 13.9481 2.03713C14.0088 2.06229 14.064 2.09917 14.1105 2.14565C14.157 2.19214 14.1939 2.24733 14.219 2.30807C14.2442 2.36881 14.2571 2.43391 14.2571 2.49966C14.2571 2.5654 14.2442 2.6305 14.219 2.69124C14.1939 2.75198 14.157 2.80717 14.1105 2.85366L8.96349 7.99965L14.1105 13.1457C14.157 13.1921 14.1939 13.2473 14.219 13.3081C14.2442 13.3688 14.2571 13.4339 14.2571 13.4997C14.2571 13.5654 14.2442 13.6305 14.219 13.6912C14.1939 13.752 14.157 13.8072 14.1105 13.8537C14.064 13.9001 14.0088 13.937 13.9481 13.9622C13.8873 13.9873 13.8222 14.0003 13.7565 14.0003C13.6907 14.0003 13.6256 13.9873 13.5649 13.9622C13.5042 13.937 13.449 13.9001 13.4025 13.8537L8.25649 8.70665L3.11049 13.8537C3.064 13.9001 3.00881 13.937 2.94807 13.9622C2.88733 13.9873 2.82223 14.0003 2.75649 14.0003C2.69075 14.0003 2.62565 13.9873 2.56491 13.9622C2.50417 13.937 2.44898 13.9001 2.40249 13.8537C2.356 13.8072 2.31913 13.752 2.29397 13.6912C2.26881 13.6305 2.25586 13.5654 2.25586 13.4997C2.25586 13.4339 2.26881 13.3688 2.29397 13.3081C2.31913 13.2473 2.356 13.1921 2.40249 13.1457L7.54949 7.99965L2.40249 2.85366Z"
                                    fill="#E53E3E"></path>
                                </g>
                              </svg>
                              @endif
                              
                            </span>
                          </div>
                        </label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault7" disabled />
                        <label class="form-check-label stretched-link" for="flexRadioDefault7">
                          <div class="d-flex flex-row gap-2 align-items-center">
                            {{ $submission->question->option_c }}
                            <span>

                              @if ('c' === $submission->question->correct_option)
                              {{-- <p>  {{ $submission->selected_option  }} and {{$submission->question->correct_option}}</p> --}}
                              <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="918d6180">
                                  <path
                                    id="6b7a15b1"
                                    d="M12.9914 3.96993C13.0596 3.9003 13.1411 3.84498 13.2309 3.80722C13.3208 3.76945 13.4173 3.75 13.5149 3.75C13.6124 3.75 13.7089 3.76945 13.7988 3.80722C13.8887 3.84498 13.9701 3.9003 14.0384 3.96993C14.3244 4.25893 14.3284 4.72593 14.0484 5.01993L8.13535 12.0099C8.06822 12.0837 7.98675 12.1429 7.89593 12.1841C7.80511 12.2252 7.70685 12.2474 7.60716 12.2493C7.50747 12.2511 7.40844 12.2327 7.31614 12.1949C7.22384 12.1572 7.14021 12.1011 7.07035 12.0299L3.47235 8.38393C3.33359 8.24242 3.25586 8.05213 3.25586 7.85393C3.25586 7.65574 3.33359 7.46545 3.47235 7.32393C3.5406 7.2543 3.62205 7.19898 3.71194 7.16122C3.80183 7.12345 3.89835 7.104 3.99585 7.104C4.09335 7.104 4.18987 7.12345 4.27976 7.16122C4.36965 7.19898 4.45111 7.2543 4.51935 7.32393L7.57135 10.4169L12.9714 3.99193L12.9914 3.96993Z"
                                    fill="#38A169"></path>
                                </g>
                              </svg>
                              @else
                              {{-- <p>is incorrect </p> --}}
                              <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="5677e891">
                                  <path
                                    id="1d6420df"
                                    d="M2.40249 2.85366C2.356 2.80717 2.31913 2.75198 2.29397 2.69124C2.26881 2.6305 2.25586 2.5654 2.25586 2.49966C2.25586 2.43391 2.26881 2.36881 2.29397 2.30807C2.31913 2.24733 2.356 2.19214 2.40249 2.14565C2.44898 2.09917 2.50417 2.06229 2.56491 2.03713C2.62565 2.01197 2.69075 1.99902 2.75649 1.99902C2.82223 1.99902 2.88733 2.01197 2.94807 2.03713C3.00881 2.06229 3.064 2.09917 3.11049 2.14565L8.25649 7.29265L13.4025 2.14565C13.449 2.09917 13.5042 2.06229 13.5649 2.03713C13.6256 2.01197 13.6907 1.99902 13.7565 1.99902C13.8222 1.99902 13.8873 2.01197 13.9481 2.03713C14.0088 2.06229 14.064 2.09917 14.1105 2.14565C14.157 2.19214 14.1939 2.24733 14.219 2.30807C14.2442 2.36881 14.2571 2.43391 14.2571 2.49966C14.2571 2.5654 14.2442 2.6305 14.219 2.69124C14.1939 2.75198 14.157 2.80717 14.1105 2.85366L8.96349 7.99965L14.1105 13.1457C14.157 13.1921 14.1939 13.2473 14.219 13.3081C14.2442 13.3688 14.2571 13.4339 14.2571 13.4997C14.2571 13.5654 14.2442 13.6305 14.219 13.6912C14.1939 13.752 14.157 13.8072 14.1105 13.8537C14.064 13.9001 14.0088 13.937 13.9481 13.9622C13.8873 13.9873 13.8222 14.0003 13.7565 14.0003C13.6907 14.0003 13.6256 13.9873 13.5649 13.9622C13.5042 13.937 13.449 13.9001 13.4025 13.8537L8.25649 8.70665L3.11049 13.8537C3.064 13.9001 3.00881 13.937 2.94807 13.9622C2.88733 13.9873 2.82223 14.0003 2.75649 14.0003C2.69075 14.0003 2.62565 13.9873 2.56491 13.9622C2.50417 13.937 2.44898 13.9001 2.40249 13.8537C2.356 13.8072 2.31913 13.752 2.29397 13.6912C2.26881 13.6305 2.25586 13.5654 2.25586 13.4997C2.25586 13.4339 2.26881 13.3688 2.29397 13.3081C2.31913 13.2473 2.356 13.1921 2.40249 13.1457L7.54949 7.99965L2.40249 2.85366Z"
                                    fill="#E53E3E"></path>
                                </g>
                              </svg>
                                
                              @endif
                              
                            </span>
                          </div>
                          
                        </label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault8" disabled />
                        <label class="form-check-label stretched-link" for="flexRadioDefault8">
                          {{-- {{ $submission->question->option_d }} --}}
                          <div class="d-flex flex-row gap-2 align-items-center">
                            {{ $submission->question->option_d }}
                            <span>

                              @if ('d' === $submission->question->correct_option)
                              {{-- <p>  {{ $submission->selected_option  }} and {{$submission->question->correct_option}}</p> --}}
                              <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="918d6180">
                                  <path
                                    id="6b7a15b1"
                                    d="M12.9914 3.96993C13.0596 3.9003 13.1411 3.84498 13.2309 3.80722C13.3208 3.76945 13.4173 3.75 13.5149 3.75C13.6124 3.75 13.7089 3.76945 13.7988 3.80722C13.8887 3.84498 13.9701 3.9003 14.0384 3.96993C14.3244 4.25893 14.3284 4.72593 14.0484 5.01993L8.13535 12.0099C8.06822 12.0837 7.98675 12.1429 7.89593 12.1841C7.80511 12.2252 7.70685 12.2474 7.60716 12.2493C7.50747 12.2511 7.40844 12.2327 7.31614 12.1949C7.22384 12.1572 7.14021 12.1011 7.07035 12.0299L3.47235 8.38393C3.33359 8.24242 3.25586 8.05213 3.25586 7.85393C3.25586 7.65574 3.33359 7.46545 3.47235 7.32393C3.5406 7.2543 3.62205 7.19898 3.71194 7.16122C3.80183 7.12345 3.89835 7.104 3.99585 7.104C4.09335 7.104 4.18987 7.12345 4.27976 7.16122C4.36965 7.19898 4.45111 7.2543 4.51935 7.32393L7.57135 10.4169L12.9714 3.99193L12.9914 3.96993Z"
                                    fill="#38A169"></path>
                                </g>
                              </svg>
                              @else
                              {{-- <p>is incorrect </p> --}}
                              <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="5677e891">
                                  <path
                                    id="1d6420df"
                                    d="M2.40249 2.85366C2.356 2.80717 2.31913 2.75198 2.29397 2.69124C2.26881 2.6305 2.25586 2.5654 2.25586 2.49966C2.25586 2.43391 2.26881 2.36881 2.29397 2.30807C2.31913 2.24733 2.356 2.19214 2.40249 2.14565C2.44898 2.09917 2.50417 2.06229 2.56491 2.03713C2.62565 2.01197 2.69075 1.99902 2.75649 1.99902C2.82223 1.99902 2.88733 2.01197 2.94807 2.03713C3.00881 2.06229 3.064 2.09917 3.11049 2.14565L8.25649 7.29265L13.4025 2.14565C13.449 2.09917 13.5042 2.06229 13.5649 2.03713C13.6256 2.01197 13.6907 1.99902 13.7565 1.99902C13.8222 1.99902 13.8873 2.01197 13.9481 2.03713C14.0088 2.06229 14.064 2.09917 14.1105 2.14565C14.157 2.19214 14.1939 2.24733 14.219 2.30807C14.2442 2.36881 14.2571 2.43391 14.2571 2.49966C14.2571 2.5654 14.2442 2.6305 14.219 2.69124C14.1939 2.75198 14.157 2.80717 14.1105 2.85366L8.96349 7.99965L14.1105 13.1457C14.157 13.1921 14.1939 13.2473 14.219 13.3081C14.2442 13.3688 14.2571 13.4339 14.2571 13.4997C14.2571 13.5654 14.2442 13.6305 14.219 13.6912C14.1939 13.752 14.157 13.8072 14.1105 13.8537C14.064 13.9001 14.0088 13.937 13.9481 13.9622C13.8873 13.9873 13.8222 14.0003 13.7565 14.0003C13.6907 14.0003 13.6256 13.9873 13.5649 13.9622C13.5042 13.937 13.449 13.9001 13.4025 13.8537L8.25649 8.70665L3.11049 13.8537C3.064 13.9001 3.00881 13.937 2.94807 13.9622C2.88733 13.9873 2.82223 14.0003 2.75649 14.0003C2.69075 14.0003 2.62565 13.9873 2.56491 13.9622C2.50417 13.937 2.44898 13.9001 2.40249 13.8537C2.356 13.8072 2.31913 13.752 2.29397 13.6912C2.26881 13.6305 2.25586 13.5654 2.25586 13.4997C2.25586 13.4339 2.26881 13.3688 2.29397 13.3081C2.31913 13.2473 2.356 13.1921 2.40249 13.1457L7.54949 7.99965L2.40249 2.85366Z"
                                    fill="#E53E3E"></path>
                                </g>
                              </svg>
                                
                              @endif
                              
                            </span>
                          </div>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
            
            {{-- <div class="card mb-4 border-0">
              <!-- Card body -->
              <div class="card-body d-flex flex-column gap-5">
                <!-- quiz -->

                <!-- quiz content -->
                <div class="d-flex align-items-md-center flex-md-row flex-column gap-1 gap-md-0 justify-content-between">
                  <div>
                    <span class="fw-bold text-info">Skipped</span>
                  </div>
                  <div class="d-flex flex-row gap-2 align-items-center">
                    <span class="fw-medium">
                      <span class="text-secondary">Time Taken:</span>
                      <span class="text-dark">00:00:08</span>
                    </span>
                    <span class="badge bg-white border text-secondary rounded-pill fw-medium">0/3 Points</span>
                  </div>
                </div>

                <!-- text -->
                <div class="d-flex flex-column gap-4">
                  <div class="d-flex flex-column gap-1">
                    <span class="text-secondary fw-semibold">Question 1</span>
                    <h3 class="mb-0">React is mainly used for building ___.</h3>
                  </div>
                  <!-- list group -->
                  <div class="list-group">
                    <div class="list-group-item list-group-item-action" aria-current="true">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="defaultCheck1" disabled />
                        <label class="form-check-label" for="defaultCheck1">Database</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="defaultCheck2" disabled />
                        <label class="form-check-label" for="defaultCheck2">Connectivity</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="defaultCheck3" disabled />
                        <label class="form-check-label" for="defaultCheck3">User interface</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="defaultCheck4" disabled />
                        <label class="form-check-label" for="defaultCheck4">Design Platform</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-4 border-warning">
              <!-- Card body -->
              <div class="card-body d-flex flex-column gap-5">
                <!-- quiz -->

                <!-- quiz content -->
                <div class="d-flex align-items-md-center flex-md-row flex-column gap-1 gap-md-0 justify-content-between">
                  <div>
                    <span class="fw-bold text-warning">Half Answer</span>
                  </div>
                  <div class="d-flex flex-row gap-2 align-items-center">
                    <span class="fw-medium">
                      <span class="text-secondary">Time Taken:</span>
                      <span class="text-dark">00:00:05</span>
                    </span>
                    <span class="badge bg-white border text-secondary rounded-pill fw-medium">3/3 Points</span>
                  </div>
                </div>

                <!-- text -->
                <div class="d-flex flex-column gap-4">
                  <div class="d-flex flex-column gap-1">
                    <span class="text-secondary fw-semibold">Question 1</span>
                    <h3 class="mb-0">React is mainly used for building ___.</h3>
                  </div>
                  <!-- list group -->
                  <div class="list-group">
                    <div class="list-group-item list-group-item-action" aria-current="true">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="defaultCheck5" disabled />
                        <label class="form-check-label" for="defaultCheck5">Database</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="defaultCheck6" disabled />
                        <label class="form-check-label" for="defaultCheck6">Connectivity</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="defaultCheck7" disabled />
                        <label class="form-check-label" for="defaultCheck7">User interface</label>
                      </div>
                    </div>
                    <!-- list group -->
                    <div class="list-group-item list-group-item-action">
                      <!-- form check -->
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="defaultCheck8" disabled />
                        <label class="form-check-label" for="defaultCheck8">Design Platform</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div> --}}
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