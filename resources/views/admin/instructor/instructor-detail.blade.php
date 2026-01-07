@extends('layout.admin.master')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Instructor Details</div>
        <div class="ps-3">

        </div>
    </div>
    <!--end breadcrumb-->

    <div class="row">
        <div class="col-xl-12 mx-auto">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="d-flex">
                            <h6 class="mb-0 white">{{ $instructor->user_name }}</h6>

                        </div>

                    </div>

                    <hr />
                    <div class="p-4 border rounded">
                        <div class="row mb-4">
                            <div class="col-lg-6 col-md-6 col-sm-12 h-100">
                                <div class="card overflow-hidden radius-10" style="background-color: #fffbec;">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between overflow-hidden align-items-center">
                                            <div class="w-70">
                                                <p>Total Instructor Bookings</p>
                                                <h4 class=""></h4>

                                            </div>
                                            <div class="w-30 d-flex justify-content-end">
                                                <div class="Icon-BG">
                                                    <i class="fa-solid fa-dollar-sign"
                                                        style="color: #fff; font-size: 20px;"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 h-100">
                                <div class="card overflow-hidden radius-10" style="background-color: #fffbec;">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between overflow-hidden align-items-center">
                                            <div class="w-70">
                                                <p>Total Complete Bookings</p>
                                                <h4 class=""></h4>

                                            </div>
                                            <div class="w-30 d-flex justify-content-end">
                                                <div class="Icon-BG">
                                                    <i class="fa-solid fa-dollar-sign"
                                                        style="color: #fff; font-size: 20px;"></i>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!--end row-->

                        <ul class="nav nav-pills nav-pills-warning mb-3" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" data-bs-toggle="pill" href="#warning-pills-JobSummary"
                                    role="tab" aria-selected="true">
                                    <div class="d-flex align-items-center">

                                        <div class="tab-title">Instructor Detail</div>
                                    </div>
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="pill" href="#warning-pills-JobDrivers" role="tab"
                                    aria-selected="false">
                                    <div class="d-flex align-items-center">

                                        <div class="tab-title">Availabilities</div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="warning-pills-JobSummary" role="tabpanel">
                                <div class="row">
                                    <div class="col-lg-8 col-md-12 col-sm-12">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-12 mb-4">
                                                <label for="">Instructor Name</label>
                                                <div class="detailField mt-1 w-100">
                                                    <p class="m-0">{{ $instructor->user_name }}</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-12 mb-4">
                                                <label for="">Instructor Email</label>
                                                <div class="detailField mt-1 w-100">
                                                    <p class="m-0">{{ $instructor->email }}</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-12 mb-4">
                                                <label for="">Instructor Phone</label>
                                                <div class="detailField mt-1 w-100">
                                                    <p class="m-0">{{ $instructor->phone }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="col-lg-4 col-md-12 col-sm-12 d-flex flex-column justify-content-center align-items-center">
                                        <div class="DriveerImage mb-4">
                                            <img id="imagePreview"
                                                src="{{ $instructor->image ?? asset('assets/images/user_default.jpg') }}"
                                                class="w-100 h-100" alt="Preview" style="border-radius: 10px;">
                                        </div>
                                        <h4>Profile Picture</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="warning-pills-JobDrivers" role="tabpanel">
                                <div class="row">
                                    @forelse ($instructor->availability as $availability)
                                        <div class="col-12 mb-4">
                                            <div class="border rounded bg-light p-3">
                                                <h5 class="mb-3"><strong>Date:</strong>
                                                    {{ \Carbon\Carbon::parse($availability->date)->format('F j, Y') }}</h5>

                                                @if ($availability->timeSlots->isNotEmpty())
                                                    <ul class="list-group">
                                                        @foreach ($availability->timeSlots as $slot)
                                                            <li
                                                                class="list-group-item d-flex justify-content-between align-items-center">
                                                                <span>
                                                                    <strong>Time:</strong>
                                                                    {{ \Carbon\Carbon::parse($slot->from_time)->format('g:i A') }}
                                                                    -
                                                                    {{ \Carbon\Carbon::parse($slot->to_time)->format('g:i A') }}
                                                                </span>
                                                                
                                                                <!-- Optional: dynamic status -->
                                                                {{-- <span class="badge bg-success">Active</span> --}}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <p class="text-muted">No time slots available for this date.</p>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <p>No Availabilities Found.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>




    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



    <script>
        // Auto-hide flash messages after 4 seconds
        setTimeout(function() {
            const successMsg = document.getElementById('success');
            const errorMsg = document.getElementById('error');

            if (successMsg) {
                successMsg.style.display = 'none';
            }

            if (errorMsg) {
                errorMsg.style.display = 'none';
            }
        }, 4000);
    </script>
@endsection
