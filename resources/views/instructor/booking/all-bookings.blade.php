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
                                    {{-- <th>Action</th> --}}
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
                                                {{ $booking->user->f_name ?? 'N/A' }}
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
                                                @if ($booking->status === 'expire')
                                                    <span class="badge rounded-pill bg-danger">Expired</span>
                                                @else
                                                    <form
                                                        action="{{ route('instructor.booking.updateStatus', $booking->id) }}"
                                                        method="POST" class="d-flex align-items-center">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" class="form-select form-select-sm me-2"
                                                            onchange="handleStatusChange(this, {{ $booking->id }})">
                                                            <option value="pending"
                                                                {{ $booking->status == 'pending' ? 'selected' : '' }}>
                                                                Pending</option>
                                                            <option value="completed"
                                                                {{ $booking->status == 'completed' ? 'selected' : '' }}>
                                                                Completed</option>
                                                            <option value="cancel"
                                                                {{ $booking->status == 'cancel' ? 'selected' : '' }}>Cancel
                                                            </option>
                                                        </select>
                                                    </form>
                                                @endif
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

    <!-- Cancel Reason Modal -->
    <div class="modal fade" id="cancelReasonModal" tabindex="-1" aria-labelledby="cancelReasonLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="cancelReasonForm" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="cancel">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cancelReasonLabel">Reason for Cancellation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <textarea name="cancel_reason" class="form-control" placeholder="Enter reason" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <script>
        function handleStatusChange(select, bookingId) {
            const selected = select.value;
            if (selected === 'cancel') {
                const form = document.getElementById('cancelReasonForm');
                form.action = `/instructor/booking/update-status/${bookingId}`;
                const modal = new bootstrap.Modal(document.getElementById('cancelReasonModal'));
                modal.show();
            } else {
                // Submit form normally for other statuses
                select.form.submit();
            }
        }
    </script>
@endsection
