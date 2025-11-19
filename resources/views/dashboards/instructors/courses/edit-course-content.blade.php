@extends('layouts.instructor')

@section('content')

    <div class="db-content">
        <div class="container">
            <div id="courseForm" class="bs-stepper">
                <div class="row">
                    <div class="offset-lg-1 col-lg-10 col-md-12 col-12">
                        <!-- Card -->
                        <div class="card mb-4 ">
                            <!-- Card Header -->
                            <div class="card-header">
                                <h4 class="mb-0">Edit Course Content</h4>
                            </div>
                            <!-- Card Body -->
                            <div class="card-body">
                                <!-- Form -->
                                <form action="{{ route('content.update', $content->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3 mb-4">
                                        <label for="facebookPage" class="form-label">Content Title
                                        </label>
                                        <input class="form-control" name="title" placeholder="Week One " value="{{ $content->title }}" type="text"
                                            required>
                                    </div>
                                    <div class="mb-3 mb-4">
                                        <label for="twitterPage" class="form-label">Content Description
                                        </label>
                                        <input class="form-control" name="description"
                                            placeholder="Introduction to web design " value="{{ $content->description }}" type="text" required>
                                    </div>
                                    <div class="mb-3 mb-4">
                                        <label for="youtubePage" class="form-label">YouTube Video URL
                                        </label>
                                        <input class="form-control" name="course_url" placeholder="geeksuidesign " value="{{ $content->course_url }}"
                                            type="text" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        Update Content
                                    </button>
                                </form>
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