@extends('layouts.admin')

@section('content')

    <section class="container-fluid p-4">
        <div class="row">
            <!-- Page Header -->
            <div class="col-lg-12 col-md-12 col-12">
                <div
                    class="border-bottom pb-3 mb-3 d-flex flex-column flex-md-row gap-3 align-items-md-center justify-content-between">
                    <div class="d-flex flex-column gap-1">
                        <h1 class="mb-0 h2 fw-bold">Courses Category</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="admin-dashboard.html">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="#">Courses</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Courses Category</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newCatgory">Add New
                            Category</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card mb-4">
                    <!-- Card header -->
                    <div class="card-header border-bottom-0">
                        <!-- Form -->
                        <form class="d-flex align-items-center">
                            <span class="position-absolute ps-3 search-icon">
                                <i class="fe fe-search"></i>
                            </span>
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                
                            @endif
                            <input type="search" class="form-control ps-6" placeholder="Search Course Category" />
                        </form>
                    </div>
                    <!-- Table -->
                    <div class="table-responsive border-0 overflow-y-hidden">
                        <table class="table mb-0 text-nowrap table-centered table-hover table-with-checkbox">
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAll" />
                                            <label class="form-check-label" for="checkAll"></label>
                                        </div>
                                    </th>
                                    <th>Category</th>
                                    <th>Slug</th>
                                    <th>Course</th>
                                    <th>Date Created</th>
                                    <th>Date Updated</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- <tr class="accordion-toggle collapsed" id="accordion1" data-bs-toggle="collapse"
                                    data-bs-parent="#accordion1" data-bs-target="#collapseOne">
                                    <td>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="categoryCheck1" />
                                            <label class="form-check-label" for="categoryCheck1"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="#" class="text-inherit position-relative">
                                            <h5 class="mb-0 text-primary-hover">
                                                <i class="fe fe-chevron-down fs-4 me-2 position-absolute ms-n4 mt-1"></i>
                                                Courses
                                            </h5>
                                        </a>
                                    </td>
                                    <td>desgincourse</td>
                                    <td>1</td>
                                    <td>16 Oct, 2020</td>
                                    <td>16 Nov, 2020</td>
                                    <td>
                                        <span class="badge bg-success">Live</span>
                                    </td>
                                    <td>
                                        <span class="dropdown dropstart">
                                            <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button"
                                                id="courseDropdown1" data-bs-toggle="dropdown" data-bs-offset="-20,20"
                                                aria-expanded="false">
                                                <i class="fe fe-more-vertical"></i>
                                            </a>
                                            <span class="dropdown-menu" aria-labelledby="courseDropdown1">
                                                <span class="dropdown-header">Action</span>
                                                <a class="dropdown-item" href="#">
                                                    <i class="fe fe-send dropdown-item-icon"></i>
                                                    Publish
                                                </a>
                                                <a class="dropdown-item" href="#">
                                                    <i class="fe fe-inbox dropdown-item-icon"></i>
                                                    Moved Draft
                                                </a>
                                                <a class="dropdown-item" href="#">
                                                    <i class="fe fe-trash dropdown-item-icon"></i>
                                                    Delete
                                                </a>
                                            </span>
                                        </span>
                                    </td>
                                </tr>
                                <tr id="collapseOne">
                                    <td>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="categoryCheck2" />
                                            <label class="form-check-label" for="categoryCheck2"></label>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="#" class="text-inherit">
                                            <h5 class="mb-0 text-primary-hover ms-3">Child Category</h5>
                                        </a>
                                    </td>
                                    <td>childcategory</td>
                                    <td>4</td>
                                    <td>16 Oct, 2020</td>
                                    <td>16 Nov, 2020</td>
                                    <td>
                                        <span class="badge bg-warning">Draft</span>
                                    </td>
                                    <td>
                                        <span class="dropdown dropstart">
                                            <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button"
                                                id="courseDropdown2" data-bs-toggle="dropdown" data-bs-offset="-20,20"
                                                aria-expanded="false">
                                                <i class="fe fe-more-vertical"></i>
                                            </a>
                                            <span class="dropdown-menu" aria-labelledby="courseDropdown2">
                                                <span class="dropdown-header">Action</span>
                                                <a class="dropdown-item" href="#">
                                                    <i class="fe fe-send dropdown-item-icon"></i>
                                                    Publish
                                                </a>
                                                <a class="dropdown-item" href="#">
                                                    <i class="fe fe-inbox dropdown-item-icon"></i>
                                                    Moved Draft
                                                </a>
                                                <a class="dropdown-item" href="#">
                                                    <i class="fe fe-trash dropdown-item-icon"></i>
                                                    Delete
                                                </a>
                                            </span>
                                        </span>
                                    </td>
                                </tr> --}}
                                @foreach ($categories as $category)

                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="categoryCheck3" />
                                                <label class="form-check-label" for="categoryCheck3"></label>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="#" class="text-inherit">
                                                <h5 class="mb-0 text-primary-hover">{{$category->name}}</h5>
                                            </a>
                                        </td>
                                        <td>{{$category->name}}</td>
                                        <td>{{$category->courses->count()}}</td>
                                        <td>{{$category->created_at->format('m,d,Y')}}</td>
                                        <td>{{$category->updated_at->format('m,d,Y')}}</td>
                                        <td>
                                            <span class="badge bg-success">Live</span>
                                        </td>
                                        <td>
                                            <span class="dropdown dropstart">
                                                <a class="btn-icon btn btn-ghost btn-sm rounded-circle" href="#" role="button"
                                                    id="courseDropdown3" data-bs-toggle="dropdown" data-bs-offset="-20,20"
                                                    aria-expanded="false">
                                                    <i class="fe fe-more-vertical"></i>
                                                </a>
                                                <span class="dropdown-menu" aria-labelledby="courseDropdown3">
                                                    <span class="dropdown-header">Action</span>
                                                    <a class="dropdown-item" href="#">
                                                        <i class="fe fe-send dropdown-item-icon"></i>
                                                        Publish
                                                    </a>
                                                    <a class="dropdown-item" href="#">
                                                        <i class="fe fe-inbox dropdown-item-icon"></i>
                                                        Moved Draft
                                                    </a>
                                                    <a class="dropdown-item" href="#">
                                                        <i class="fe fe-trash dropdown-item-icon"></i>
                                                        Delete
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
    </section>


    <div class="modal fade" id="newCatgory" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title mb-0" id="newCatgoryLabel">Create New Category</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form  action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3 mb-2">
                            <label class="form-label" for="title">
                                Category Name
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control" placeholder="Write a Category" id="title" required autofocus />
                            {{-- <small>Field must contain a unique value</small> --}}
                            <div class="invalid-feedback">Please enter category.</div>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">Add New Category</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection