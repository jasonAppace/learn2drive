@extends('layout.instructor.master')

<style>
    /* Add to your existing styles */
    .table-warning {
        background-color: rgba(255, 193, 7, 0.1);
    }

    .disabled {
        pointer-events: none;
        opacity: 0.6;
    }

    .calendar-grid {
        border-radius: 0.5rem;
        overflow: hidden;
    }

    .calendar-header {
        display: flex;
        border-bottom: 1px solid #f0f0f0;
    }

    .calendar-row {
        display: flex;
        border-bottom: 1px solid #f0f0f0;
    }

    .calendar-row:last-child {
        border-bottom: none;
    }

    .calendar-day-header,
    .calendar-day {
        flex: 1;
        min-height: 50px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 5px;
    }

    .calendar-day {
        cursor: pointer;
        transition: all 0.2s ease;
        background: white;
    }

    .calendar-day:hover {
        background-color: #f8f9fa;
    }

    .calendar-day.has-availability {
        background-color: #ff691b;
    }


    .calendar-day.has-availability:hover {
        background-color: #e1f0ff;
    }

    .day-number {
        font-size: 0.9rem;
        font-weight: 500;
    }

    .availability-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: #0d6efd;
        margin-top: 3px;
    }

    .empty {
        background-color: #f9f9f9;
        cursor: default;
    }

    .slots-display-area {
        min-height: 200px;
    }

    /* Responsive adjustments */
    @media (max-width: 576px) {

        .calendar-day-header,
        .calendar-day {
            min-height: 40px;
        }

        .day-number {
            font-size: 0.8rem;
        }
    }
</style>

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

    <div class="container">
        <!-- Calendar Card -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-muted">Availability Calendar</h5>
                    <div class="btn-group">
                        <a href="{{ route('set.availability') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> Add Availability
                        </a>
                    </div>
                </div>

                <!-- Month Navigation -->
                <div class="d-flex justify-content-between align-items-center my-3">
                    <a href="{{ route('all.availability', ['month' => $month - 1, 'year' => $month == 1 ? $year - 1 : $year]) }}"
                        class="btn btn-sm btn-outline-secondary month-nav">
                        <i class="bi bi-chevron-left"></i> Prev
                    </a>
                    <h4 class="mb-0 text-center flex-grow-1">{{ \Carbon\Carbon::create($year, $month)->format('F Y') }}</h4>
                    <a href="{{ route('all.availability', ['month' => $month + 1, 'year' => $month == 12 ? $year + 1 : $year]) }}"
                        class="btn btn-sm btn-outline-secondary month-nav">
                        Next <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="card-body p-0">
                <!-- Calendar Grid -->
                <div class="calendar-grid">
                    <!-- Weekday Headers -->
                    <div class="calendar-header bg-light">
                        @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                            <div class="calendar-day-header py-2 text-center text-muted fw-normal small">
                                {{ substr($day, 0, 3) }}
                            </div>
                        @endforeach
                    </div>

                    <!-- Calendar Days -->
                    <div class="calendar-body">
                        @php
                            $firstDay = \Carbon\Carbon::create($year, $month, 1);
                            $daysInMonth = $firstDay->daysInMonth;
                            $startDay = $firstDay->dayOfWeek;
                            $currentDay = 1;
                        @endphp

                        @for ($i = 0; $i < 6; $i++)
                            <div class="calendar-row">
                                @for ($j = 0; $j < 7; $j++)
                                    @if (($i === 0 && $j < $startDay) || $currentDay > $daysInMonth)
                                        <div class="calendar-day empty"></div>
                                    @else
                                        @php
                                            $currentDate = \Carbon\Carbon::create($year, $month, $currentDay)->format(
                                                'Y-m-d',
                                            );
                                            $hasAvailability = in_array($currentDate, $availableDates);
                                        @endphp
                                        <div class="calendar-day {{ $hasAvailability ? 'has-availability' : '' }}"
                                            data-date="{{ $currentDate }}"
                                            onclick="fetchAvailabilitySlots('{{ $currentDate }}')">
                                            <div class="day-number">{{ $currentDay }}</div>
                                            @if ($hasAvailability)
                                                <div class="availability-dot"></div>
                                            @endif
                                        </div>
                                        @php $currentDay++; @endphp
                                    @endif
                                @endfor
                            </div>
                            @if ($currentDay > $daysInMonth)
                                @break
                            @endif
                        @endfor
                    </div>
                </div>
            </div>
        </div>

        <!-- Slots Display Area -->
        <div class="card mt-4 shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0">Available Time Slots</h5>
            </div>
            <div class="card-body">
                <div id="slots-container" class="slots-display-area">
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-calendar3" style="font-size: 2rem;"></i>
                        <p class="mt-2">Select a date to view available time slots</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add this modal at the bottom of your page -->
    <div class="modal fade" id="bookingDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Booking Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="bookingDetailsContent">
                    <!-- Loaded dynamically -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script>
        const availabilitySlotRoute = "{{ route('instructor.availability.slots') }}";
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            function getCsrfToken() {
                const meta = document.querySelector('meta[name="csrf-token"]');
                return meta ? meta.content : '';
            }

            window.fetchAvailabilitySlots = function(date) {
                if (!date) return console.error('No date provided');

                const container = document.getElementById('slots-container');
                container.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2">Loading availability data...</p>
            </div>`;

                fetch(`${availabilitySlotRoute}?date=${date}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': getCsrfToken()
                        }
                    })
                    .then(async res => {
                        if (!res.ok) {
                            const err = await res.json().catch(() => ({}));
                            throw new Error(err.message || 'Failed to fetch availability data');
                        }
                        return res.json();
                    })
                    .then(data => {
                        if (!Array.isArray(data)) throw new Error('Invalid data format');
                        updateSlotsDisplay(date, data);
                    })
                    .catch(err => {
                        container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    ${err.message}
                    <button onclick="fetchAvailabilitySlots('${date}')" class="btn btn-sm btn-outline-danger ms-2">Retry</button>
                </div>`;
                    });
            };

            function updateSlotsDisplay(date, slots) {
                const container = document.getElementById('slots-container');
                if (!container) return;

                let html = '';

                if (slots.length > 0) {
                    html += `
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Availability for ${new Date(date).toLocaleDateString()}</h5>
                        <span class="badge bg-light text-primary">${slots.length} slot(s)</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="35%">Time Slot</th>
                                        <th width="25%">Status</th>
                                        <th width="40%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>`;

                    slots.forEach(slot => {
                        const isBooked = slot.is_booked;
                        const bookings = slot.booking_details || [];

                        const bookingInfo = bookings.map(b => `
                    <div class="small text-muted mt-1">
                        <i class="bi bi-person-fill"></i> ${b.student_name || 'Student'}
                    </div>`).join('');

                        const encodedData = btoa(JSON.stringify(bookings));

                        html += `
                    <tr class="${isBooked ? 'table-warning' : ''}">
                        <td class="align-middle">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock-history me-2 ${isBooked ? 'text-danger' : 'text-success'}"></i>
                                <div>
                                    ${formatTime(slot.from_time)} - ${formatTime(slot.to_time)}
                                    ${bookingInfo}
                                </div>
                            </div>
                        </td>
                        <td class="align-middle">
                            <span class="badge ${isBooked ? 'bg-danger' : 'bg-success'}">
                                ${isBooked ? 'Booked' : 'Available'}
                            </span>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex gap-2">
                                <a href="/instructor/availability/edit/${slot.availability_id}" 
                                   class="btn btn-sm ${isBooked ? 'btn-outline-secondary disabled' : 'btn-outline-primary'}"
                                   ${isBooked ? 'aria-disabled="true" tabindex="-1"' : ''}>
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                ${isBooked ? `
                                        <button class="btn btn-sm btn-outline-info" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#bookingDetailsModal"
                                                onclick="showBookingDetails('${encodedData}')">
                                            <i class="bi bi-info-circle"></i> Details
                                        </button>` : ''}
                            </div>
                        </td>
                    </tr>`;
                    });

                    html += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>`;
                } else {
                    html = `
                <div class="alert alert-info">
                    <i class="bi bi-calendar-x me-2"></i>
                    No availability set for ${new Date(date).toLocaleDateString()}
                </div>`;
                }

                container.innerHTML = html;
            }

            function formatTime(timeStr) {
                return new Date(`1970-01-01T${timeStr}`).toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
            }

            window.showBookingDetails = function(base64Data) {
                const modalContent = document.getElementById('bookingDetailsContent');
                if (!modalContent || !base64Data) return;

                let bookings = [];
                try {
                    bookings = JSON.parse(atob(base64Data));
                } catch (e) {
                    modalContent.innerHTML = `<p>Invalid booking data.</p>`;
                    return;
                }

                if (!Array.isArray(bookings) || bookings.length === 0) {
                    modalContent.innerHTML = `<p>No booking details found.</p>`;
                    return;
                }

                modalContent.innerHTML = bookings.map(b => `
            <div class="mb-3 border-bottom pb-2">
                <h6>Student Name</h6>
                <p>${b.student_name}</p>
                <h6>Booking Time</h6>
                <p>${formatTime(b.start_time)} - ${formatTime(b.end_time)}</p>
                
            </div>`).join('');

                const modalEl = document.getElementById('bookingDetailsModal');
                if (modalEl) {
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            };
        });
    </script>

@endsection
