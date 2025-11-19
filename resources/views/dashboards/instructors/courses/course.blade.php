@extends('layouts.instructor')

@section('content')

    <div class="db-content">
        <div class="container mb-4">
            <div class="row mb-5">
                <div class="col-12">
                    <div class="d-flex flex-row align-items-center justify-content-between">
                        <h1 class="h2 mb-0">Courses</h1>

                        <a href="#" class="btn btn-primary d-flex flex-row gap-2">
                            <span>Add new Courses</span>
                            <span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-plus-circle-fill" viewBox="0 0 16 16">
                                    <path
                                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v-3h3a.5.5 0 0 0 0-1h-3z" />
                                </svg></span>
                        </a>

                    </div>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-12">
                    <form class="row gx-3 justify-content-between">
                        <div class="col-xl-3 col-lg-9 col-md-7 col-12 mb-lg-0 mb-2">
                            <input type="search" class="form-control" placeholder="Search Your Courses">
                        </div>
                        <div class=" col-xl-2 col-lg-3 col-md-5 col-12">
                            <select class="form-select" data-choices="">
                                <option value="">Sort By</option>
                                <option value="Newest">Newest</option>
                                <option value="High Rated">High Rated</option>
                                <option value="Law Rated">Law Rated</option>
                                <option value="High Earned">High Earned</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <!-- Card -->
                    <div class="card mb-4 overflow-hidden">
                        <!-- Table -->
                        <div class="table-responsive overflow-y-hidden">
                            <table class="table mb-0 text-nowrap table-hover table-centered text-nowrap">
                                <thead class="table-light">
                                    <tr>
                                        <th>Courses</th>
                                        <th>Students</th>
                                        <th>Rating</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($courses as $course)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <a href="#">
                                                            <img src="{{ asset($course->image) }}" alt="course"
                                                                class="rounded img-4by3-lg">
                                                        </a>
                                                    </div>
                                                    <div class="ms-3">
                                                        <h4 class="mb-1 h5">
                                                            <a href="#" class="text-inherit">{{$course->title}}</a>
                                                        </h4>
                                                        <ul class="list-inline fs-6 mb-0">
                                                            <li class="list-inline-item">
                                                                <span class="align-text-bottom">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="10"
                                                                        height="10" fill="currentColor" class="bi bi-clock"
                                                                        viewBox="0 0 16 16">
                                                                        <path
                                                                            d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z">
                                                                        </path>
                                                                        <path
                                                                            d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z">
                                                                        </path>
                                                                    </svg>
                                                                </span>
                                                                <span>1h 30m</span>
                                                            </li>
                                                            <li class="list-inline-item">
                                                                <svg class="me-1 mt-n1" width="16" height="16"
                                                                    viewBox="0 0 16 16" fill="none"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <rect x="3" y="8" width="2" height="6" rx="1"
                                                                        fill="#754FFE"></rect>
                                                                    <rect x="7" y="5" width="2" height="9" rx="1"
                                                                        fill="#DBD8E9"></rect>
                                                                    <rect x="11" y="2" width="2" height="12" rx="1"
                                                                        fill="#DBD8E9"></rect>
                                                                </svg>
                                                                Beginner
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $course->payments_count }}</td>
                                            <td>
                                                <span class="lh-1">
                                                    <span class="text-warning">4.5</span>
                                                    <span class="mx-1 align-text-top">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11"
                                                            fill="currentColor" class="bi bi-star-fill text-warning"
                                                            viewBox="0 0 16 16">
                                                            <path
                                                                d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z">
                                                        </svg>
                                                    </span>
                                                    (3,250)
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">Live</span>
                                            </td>
                                            <td>
                                                <span class="dropdown dropstart">
                                                    <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#"
                                                        role="button" id="courseDropdown" data-bs-toggle="dropdown"
                                                        data-bs-offset="-20,20" aria-expanded="false">
                                                        <i class="fe fe-more-vertical"></i>
                                                    </a>
                                                    <span class="dropdown-menu" aria-labelledby="courseDropdown">
                                                        <span class="dropdown-header">Setting</span>
                                                        <a class="dropdown-item" href="#">
                                                            <i class="fe fe-edit dropdown-item-icon"></i>
                                                            Edit
                                                        </a>
                                                        <a class="dropdown-item" href="#">
                                                            <i class="fe fe-trash dropdown-item-icon"></i>
                                                            Remove
                                                        </a>
                                                    </span>
                                                </span>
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
    <!-- Scroll top -->
    <div class="btn-scroll-top">
        <svg class="progress-square svg-content" width="100%" height="100%" viewBox="0 0 40 40">
            <path
                d="M8 1H32C35.866 1 39 4.13401 39 8V32C39 35.866 35.866 39 32 39H8C4.13401 39 1 35.866 1 32V8C1 4.13401 4.13401 1 8 1Z" />
        </svg>
    </div>

@endsection