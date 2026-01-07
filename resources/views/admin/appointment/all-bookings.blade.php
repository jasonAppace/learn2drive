@extends('layout.admin.master')

@section('content')
    <div class="">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="   pe-3" style="font-size: 20px;">All Users bookings</div>
            <div class="ms-auto">

            </div>
        </div>
        <!--end breadcrumb-->
        <hr>


        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <h6 class="mb-0 text-uppercase">All Users bookings</h6>
                        <hr>
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>User Name</th>
                                        <th>Instructor Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Schedule Date</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Booking Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bookings as $booking)
                                        <tr>
                                            <td>
                                                <div class="tableContent d-flex align-items-center"><img
                                                        src="{{ $booking->user->image ?? asset('assets/images/user_default.jpg') }}"
                                                        class="tableRoundImg" alt=""></div>
                                            </td>
                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    {{ $booking->user->f_name ." ".  $booking->user->l_name  ?? 'N/A' }}</div>
                                            </td>
                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    @if ($booking->status === 'cancel')
                                                        <form
                                                            action="{{ route('admin.booking.assignInstructor', $booking->id) }}"
                                                            method="POST" class="d-flex align-items-center">
                                                            @csrf
                                                            @method('PATCH')
                                                            <select name="instructor_id" class="form-select form-select-sm"
                                                                onchange="this.form.submit()">
                                                                <option value="">Assign Instructor</option>
                                                                @foreach ($instructors as $instructor)
                                                                    <option value="{{ $instructor->id }}"
                                                                        {{ $booking->instructor_id == $instructor->id ? 'selected' : '' }}>
                                                                        {{ $instructor->f_name . " " . $instructor->l_name ?? 'Instructor #' . $instructor->id }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </form>
                                                    @else
                                                        {{ $booking->instructor->f_name . " " . $booking->instructor->l_name ?? 'N/A' }}
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    {{ $booking->user->cell_phone ?? 'N/A' }}</div>
                                            </td>
                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    {{ $booking->user->email ?? 'N/A' }}</div>
                                            </td>

                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    {{ $booking->date ?? 'N/A' }}</div>
                                            </td>

                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    {{ $booking->from_time ?? 'N/A' }}</div>
                                            </td>

                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    {{ $booking->to_time ?? 'N/A' }}</div>
                                            </td>

                                            <td>
                                                <div class="tableContent d-flex align-items-center"><span
                                                        class="badge rounded-pill bg-info">{{ $booking->created_at->format('Y-m-d') ?? 'N/A' }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    <span
                                                        class="badge rounded-pill 
                                                            {{ $booking->status == 'pending'
                                                                ? 'bg-secondary'
                                                                : ($booking->status == 'completed'
                                                                    ? 'bg-success'
                                                                    : ($booking->status == 'cancel'
                                                                        ? 'bg-danger'
                                                                        : 'bg-light text-dark')) }}">
                                                        {{ ucfirst($booking->status) }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    <div class="btn-group">
                                                        <a href="{{ route('user.detail', $booking->user->id) }}"
                                                            class="btn btn-outline-dark"><i class="lni lni-eye"></i></a>
                                                        <a href="{{ route('chat.view', $booking->id) }}"
                                                            class="btn btn-outline-dark"><i class="lni lni-message"></i></a>
                                                        <button class="btn btn-outline-dark"><i
                                                                class="lni lni-pencil"></i></button>
                                                        <button class="btn btn-outline-dark"><i
                                                                class="fadeIn animated bx bx-trash"></i></button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--end row-->

    </div>
@endsection
