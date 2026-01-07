@extends('layout.admin.master')

@section('content')
    <div class="">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="   pe-3" style="font-size: 20px;">All Instructors Schedules</div>
            <div class="ms-auto">

            </div>
        </div>
        <!--end breadcrumb-->
        <hr>


        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <h6 class="mb-0 text-uppercase">All Instructors Schedules</h6>
                        <hr>
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Schedule Date</th>
                                        <th>Time Slots</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($schedules as $schedule)
                                        <tr>
                                            <td>
                                                <div class="tableContent d-flex align-items-center"><img
                                                        src="{{ $schedule->instructor->image ?? asset('assets/images/user_default.jpg') }}"
                                                        class="tableRoundImg" alt=""></div>
                                            </td>
                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    {{ $schedule->instructor->user_name ?? 'N/A' }}</div>
                                            </td>
                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    {{ $schedule->instructor->phone ?? 'N/A' }}</div>
                                            </td>
                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    {{ $schedule->instructor->email ?? 'N/A' }}</div>
                                            </td>

                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    <span
                                                        class="badge rounded-pill {{ $schedule->instructor->status == 1 ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ $schedule->instructor->status == 1 ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </div>
                                            </td>

                                            <!-- Schedule Date -->
                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    <span class="badge rounded-pill bg-info">
                                                        {{ \Carbon\Carbon::parse($schedule->date)->format('Y-m-d') ?? 'N/A' }}
                                                    </span>
                                                </div>
                                            </td>

                                            <!-- Time Slots -->
                                            <td>
                                                <div class="tableContent d-flex flex-column align-items-start">
                                                    @if (!empty($schedule->timeSlots) && is_iterable($schedule->timeSlots))
                                                        @foreach ($schedule->timeSlots as $slot)
                                                            <span class="badge bg-primary mb-1">
                                                                {{ \Carbon\Carbon::parse($slot->from_time)->format('h:i A') }}
                                                                -
                                                                {{ \Carbon\Carbon::parse($slot->to_time)->format('h:i A') }}
                                                            </span>
                                                        @endforeach
                                                    @else
                                                        <span class="text-muted">No Time Slots</span>
                                                    @endif
                                                </div>
                                            </td>



                                            <td>
                                                <div class="tableContent d-flex align-items-center">
                                                    <div class="btn-group">
                                                        <a href="{{ route('instructor.detail', $schedule->instructor->id) }}"
                                                            class="btn btn-outline-dark"><i class="lni lni-eye"></i></a>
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
