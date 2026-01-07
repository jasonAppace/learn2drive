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
        <div class="breadcrumb-title pe-3">User Details</div>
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
                            <h6 class="mb-0 white">{{ $user->f_name . ' ' . $user->l_name }}</h6>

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
                                                <p>Total User Upcoming Bookings</p>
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
                                                <p>Total User Complete Bookings</p>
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

                                        <div class="tab-title">User Detail</div>
                                    </div>
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="pill" href="#warning-pills-JobDrivers" role="tab"
                                    aria-selected="false">
                                    <div class="d-flex align-items-center">

                                        <div class="tab-title">Bookings</div>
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
                                                <label for="">User Name</label>
                                                <div class="detailField mt-1 w-100">
                                                    <p class="m-0">{{ $user->f_name . ' ' . $user->l_name }}</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-12 mb-4">
                                                <label for="">User Email</label>
                                                <div class="detailField mt-1 w-100">
                                                    <p class="m-0">{{ $user->email }}</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-12 mb-4">
                                                <label for="">User Phone</label>
                                                <div class="detailField mt-1 w-100">
                                                    <p class="m-0">{{ $user->cell_phone }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="col-lg-4 col-md-12 col-sm-12 d-flex flex-column justify-content-center align-items-center">
                                        <div class="DriveerImage mb-4">
                                            <img id="imagePreview"
                                                src="{{ $user->image ?? asset('assets/images/user_default.jpg') }}"
                                                class="w-100 h-100" alt="Preview" style="border-radius: 10px;">
                                        </div>
                                        <h4>Profile Picture</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="warning-pills-JobDrivers" role="tabpanel">
                                <div class="row">
                                    @forelse ($user->bookings as $appointment)
                                        <div class="col-md-4 mb-3">
                                            <div class="ReceiptDetailDiv new border p-3 rounded bg-light">
                                                <div class="ReceiptAmount"><strong>Lesson Date:</strong>
                                                    {{ $appointment->date }}
                                                </div>
                                                <div class="ReceiptAmount"><strong>Lesson Time:</strong>
                                                    {{ $appointment->from_time }} - {{ $appointment->to_time }}
                                                </div>

                                                <div class="ReceiptAmount"><strong>Pick-Up Address:</strong>
                                                    {{ $appointment->pickup_address }}
                                                </div>

                                                <div class="ReceiptAmount"><strong>Pick-up Time:</strong>
                                                    {{ $appointment->go_to_pickup_at ?? 'N/A' }}
                                                </div>

                                                <div class="ReceiptAmount"><strong>Arrival Time:</strong>
                                                    {{ $appointment->arrived_at ?? 'N/A' }}
                                                </div>

                                                <div class="ReceiptAmount"><strong>Lesson Start Time:</strong>
                                                    {{ $appointment->lesson_started_at ?? 'N/A' }}
                                                </div>

                                                <div class="ReceiptAmount"><strong>Lesson End Time:</strong>
                                                    {{ $appointment->lesson_ended_at ?? 'N/A' }}
                                                </div>

                                                <div class="ReceiptAmount"><strong>Lesson Duration:</strong>
                                                    {{ $appointment->lesson_duration ?? 'N/A' }}
                                                </div>

                                                <div class="ReceiptAmount"><strong>Lesson Travel (KM):</strong>
                                                    {{ $appointment->km_driven ?? 'N/A' }}
                                                </div>

                                                <div class="ReceiptAmount"><strong>Status:</strong>
                                                    {{ ucfirst($appointment->status) }}</div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <p>No Bookings found.</p>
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
