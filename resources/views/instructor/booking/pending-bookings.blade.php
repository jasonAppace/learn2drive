@php
    use Carbon\Carbon;
@endphp

@extends('layout.instructor.master')

@section('content')
    <div class="">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="   pe-3" style="font-size: 20px;">Active Bookings</div>
            <div class="ms-auto">
                <div class="btn-group">
                    <!-- <a href="CreateJob.php" type="button" class="btn btn-primary"></a> -->
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <hr>
    </div>


    <div class="row">
        <div class="col-12 col-lg-12 col-xl-12 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-body">
                    <h6 class="mb-0 text-uppercase">Active Bookings</h6>
                    <hr>
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Student Name</th>
                                    <th>Time</th>
                                    <th>Booking Date</th>
                                    <th>Status</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookings as $booking)
                                    <tr>
                                        <td>
                                            <div class="tableContent d-flex align-items-center">
                                                {{ $loop->iteration }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="tableContent d-flex align-items-center">
                                                {{ $booking->user->user_name ?? 'N/A' }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="tableContent d-flex align-items-center">
                                                {{ \Carbon\Carbon::parse($booking->from_time)->format('h:i A') }}
                                                To
                                                {{ \Carbon\Carbon::parse($booking->to_time)->format('h:i A') }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="tableContent d-flex align-items-center">
                                                {{ \Carbon\Carbon::parse($booking->date)->format('m/d/y') }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="tableContent d-flex align-items-center">
                                                <span
                                                    class="badge rounded-pill 
                                                        {{ $booking->status === 'pending' ? 'bg-warning' : '' }}
                                                        {{ $booking->status === 'completed' ? 'bg-success' : '' }}
                                                        {{ $booking->status === 'cancel' ? 'bg-danger' : '' }}
                                                        {{ $booking->status === 'expire' ? 'bg-secondary' : '' }}">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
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
@endsection
