@extends('layout.web.master')

<style>
    .slot-label {
        background: #ff691b;
        padding: 6px 6px;
        color: #fff;
    }

    .slot-time input {
        border: none !important;
        border-bottom: 1px solid #ff691b !important;
        border-radius: 0 !important
    }

    .themeCardHeader {
        background: #ff691b;
        color: #fff;
    }

    table th,
    table td {
        border: 1px solid #dfdfdf !important;
    }
</style>

@section('content')
    <!------------------------------------------ Schedule Section Start ------------------------------------------->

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

    <section class="packages-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="packages-head">
                        <h2>Check Availability</h2>

                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($availabilityResults as $result)
                    <div class="col-12 mt-5 animate__animated animate__fadeInDown">
                        <div class="card">
                            <div class="card-header themeCardHeader">
                                <p>
                                    {{ \Carbon\Carbon::parse($result['date'])->format('l, F d, Y') }} -
                                    Appointment at {{ \Carbon\Carbon::parse($result['time'])->format('h:i A') }}
                                </p>
                            </div>
                            <div class="card-body">
                                @if ($result['instructors']->isEmpty())
                                    <p class="text-muted text-center">No instructors available around your appointment time.
                                    </p>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Available Lesson Time</th>
                                                    <th>Instructor</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($result['instructors'] as $availability)
                                                    @foreach ($availability->timeSlots as $slot)
                                                        @php
                                                            $appointmentTime = \Carbon\Carbon::parse($result['time']);
                                                            $from = \Carbon\Carbon::parse($slot->from_time);
                                                            $to = \Carbon\Carbon::parse($slot->to_time);
                                                        @endphp

                                                        @if ($appointmentTime->between($from, $to))
                                                            <tr>
                                                                <td>{{ $from->format('h:i A') }} -
                                                                    {{ $to->format('h:i A') }}</td>
                                                                <td>{{ $availability->instructor->user_name ?? 'N/A' }}</td>
                                                                @php
                                                                    $isBooked = in_array(
                                                                        $slot->from_time,
                                                                        $userBookedSlots,
                                                                    );
                                                                @endphp

                                                                <td>
                                                                    @if ($isBooked)
                                                                        <button class="btn btn-secondary"
                                                                            disabled>Booked</button>
                                                                    @else
                                                                        <button class="btn btn-primary schedule-btn"
                                                                            data-instructor="{{ $availability->instructor_id }}"
                                                                            data-from="{{ $slot->from_time }}"
                                                                            data-to="{{ $slot->to_time }}"
                                                                            data-date="{{ $availability->date }}">
                                                                            Schedule a Lesson
                                                                        </button>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="confirmBookingModal" tabindex="-1" aria-labelledby="confirmBookingModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="bookingForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Lesson Booking</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to book this lesson?</p>
                        <input type="hidden" name="instructor_id" id="instructor_id">
                        <input type="hidden" name="date" id="date">
                        <input type="hidden" name="from_time" id="from_time">
                        <input type="hidden" name="to_time" id="to_time">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Confirm Booking</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>






    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const scheduleButtons = document.querySelectorAll('.schedule-btn');

            scheduleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const instructorId = this.dataset.instructor;
                    const date = this.dataset.date;
                    const fromTime = this.dataset.from;
                    const toTime = this.dataset.to;

                    document.getElementById('instructor_id').value = instructorId;
                    document.getElementById('date').value = date;
                    document.getElementById('from_time').value = fromTime;
                    document.getElementById('to_time').value = toTime;

                    const modal = new bootstrap.Modal(document.getElementById(
                        'confirmBookingModal'));
                    modal.show();
                });
            });

            document.getElementById('bookingForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const instructorId = this.instructor_id.value;
                const date = this.date.value;
                const fromTime = this.from_time.value;
                const toTime = this.to_time.value;

                fetch('{{ route('book.lesson') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            instructor_id: instructorId,
                            date: date,
                            from_time: fromTime,
                            to_time: toTime
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert("Lesson booked successfully!");
                            // Disable & update the booked button on the page immediately
                            const btn = document.querySelector(
                                `button.schedule-btn[data-instructor="${instructorId}"][data-from="${fromTime}"]`
                            );
                            if (btn) {
                                const timeSlotRow = btn.closest(
                                'tr'); 
                                if (timeSlotRow) {
                                    timeSlotRow.style.display = 'none'; 
                                }
                            }
                            // Hide modal after booking
                            const modalEl = document.getElementById('confirmBookingModal');
                            const modal = bootstrap.Modal.getInstance(modalEl);
                            modal.hide();
                        } else {
                            alert("Failed to book lesson.");
                        }
                    })
                    .catch(() => alert("Error occurred while booking."));
            });
        });
    </script>



@endsection
