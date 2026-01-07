@extends('layout.web.master')

<style>
    /* Add these styles to your existing CSS */
    .book-btn-wrapper {
        text-align: center;
        padding: 15px 0;
    }

    .book-btn-wrapper button {
        padding: 10px 30px;
        font-size: 16px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .book-btn-wrapper button:hover {
        background: #0069d9;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Update package card styles */
    .package-card {
        border: 1px solid #ddd;
        padding: 15px;
        border-radius: 5px;
        background: white;
        transition: all 0.3s ease;
        margin-bottom: 10px;
    }

    .package-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .package-card input[type="radio"]:checked+label {
        background-color: #f0f8ff;
        border-left: 3px solid #0066cc;
        padding-left: 12px;
        margin-left: -15px;
    }

    /* Add-ons styles */
    .add-ons {
        margin-top: 15px;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 5px;
    }

    .add-on {
        margin: 8px 0;
    }

    .add-on input[type="checkbox"] {
        margin-right: 8px;
    }

    .form-main-wrapper {
        /* min-height: calc(100vh - 200px); */
        /* Adjust based on your footer height */
        padding-bottom: 50px;
        padding-top: 50px;
        /* Creates space between content and footer */
        position: relative;
    }

    /* Ensure the footer stays at bottom */
    footer {
        position: relative;
        clear: both;
        margin-top: 50px;
        /* Additional space above footer */
    }

    /* If you're using a sticky footer, add this */
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .form-main-wrapper {
        flex: 1;
    }

    .calendly-wrapper {
        /* padding-bottom: 80px; */
        /* Increased bottom padding */
        position: relative;
        min-height: 60vh;
        /* Ensures minimum height */
    }

    .package-selection-wrapper {
        margin-bottom: 50px;
        /* Extra space before footer */
        position: relative;
        z-index: 1;
        /* Ensures it stays above footer */
    }

    /* Clearfix for the form container */
    .containers::after {
        content: "";
        display: table;
        clear: both;
    }

    /* Footer spacing */
    footer {
        margin-top: 80px !important;
        /* Important to override any other styles */
        padding-top: 40px;
        position: relative;
        clear: both;
    }

    .package-selection-container {
        position: relative;
        /* padding: 20px 0; */
        /* margin: 40px 0; */
        background: #fff;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
    }

    .C-wrapper {
        padding: 20px;
        width: 330px;
    }
    .time-active .containers, .form-active .containers {
        max-width: 100% !important;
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

    <div class="form-main-wrapper">
        <form action="{{ route('appointment.store') }}" method="post" id="appointmentForm">
            @csrf
            <section class="calendly-wrapper">
                <div class="containers">
                    <div class="MobileCalender d-flex">
                        <div class="col">
                            <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                            <input type="hidden" name="date" id="appointment_date"
                                value="{{ old('date', $preFill['date'] ?? '') }}">
                            <input type="hidden" name="time" id="appointment_time"
                                value="{{ old('time', $preFill['from_time'] ?? '') }}">
                            <input type="hidden" name="instructor_id" id="appointment_instructor"
                                value="{{ old('instructor_id', $preFill['instructor_id'] ?? '') }}">
                            <input type="hidden" name="availability_id" id="appointment_availability"
                                value="{{ old('availability_id', $preFill['availability_id'] ?? '') }}">

                            <div class="calender-wrapper">
                                <h3>Select a Date & Time</h3>
                                <div id="datepicker"></div>
                            </div>
                        </div>

                        <div class="MobileCalenderTime tim-col d-flex">
                            <div id="wrapper-time" class="wrapper-time">
                                <p class="bgText"></p>
                                <div class="slot-wrapper">
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>09:00am</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>09:30am</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>10:00am</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>10:30am</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>11:00am</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>11:30am</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>12:00pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>12:30pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>01:00pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>01:30pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>02:00pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>02:30pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>03:00pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>03:30pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>04:00pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>04:30pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>05:00pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>05:30pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>06:00pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>06:30pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                    <a href="#address-selection-wrapper">
                                        <div class="time-slot"><span>07:00pm</span>
                                            <div class="book-now-btn">Book Now</div>
                                        </div>
                                    </a>
                                </div>
                            </div>

                            <!-- Address Selection Section -->
                            <div id="address-selection-wrapper" class="address-selection-wrapper C-wrapper h-100"
                                style="display: none; border-left: 1px solid #ddd;">
                                <h3>Enter Your Pickup Location</h3>
                                <div class="form-group mt-3">
                                    <label for="pickup_address">Pickup Address</label>
                                    <input type="text" name="pickup_address" id="pickup_address" class="form-control"
                                        placeholder="Enter pickup location" required>
                                    <input type="hidden" name="pickup_lat" id="pickup_lat">
                                    <input type="hidden" name="pickup_lng" id="pickup_lng">
                                    <div id="pickup_map"
                                        style="display:none; width:100%; height:350px; margin-top:10px; border-radius:10px;">
                                    </div>
                                    <a href="#instructor-selection-wrapper">
                                        <button type="button" id="confirmLocationBtn" class="btn btn-primary mt-2"
                                        disabled>Confirm Location</button>
                                    </a>
                                </div>
                            </div>

                            <!-- New Instructor Selection Section -->
                            <div id="instructor-selection-wrapper" class="instructor-selection-wrapper C-wrapper h-100"
                                style="display: none;border-left: 1px solid #ddd;">
                                <h3>Select an Instructor</h3>

                            </div>

                            <!-- Package Selection Section (initially hidden) -->
                            <div id="package-selection-container" class="package-selection-container">
                                <div class="package-selection-wrapper C-wrapper h-100"
                                    style="display: none;border-left: 1px solid #ddd;">
                                    <h3>Select a Package</h3>
                                    <div class="package-list">
                                        @foreach ($packages as $package)
                                            <div class="package-card">
                                                <input type="radio" name="package_id" id="package_{{ $package->id }}"
                                                    value="{{ $package->id }}" required>
                                                <label for="package_{{ $package->id }}">
                                                    <h4>{{ $package->title }}</h4>
                                                    <div class="add-ons" style="display: none;">
                                                        @if ($package->addOns->count() > 0)
                                                            <p>Package Add-Ons:</p>
                                                            @foreach ($package->addOns as $addOn)
                                                                @php
                                                                    // Extract number of lessons from text, e.g. "3 Pack" => 3
                                                                    preg_match(
                                                                        '/(\d+)\s*Pack/',
                                                                        $addOn->text,
                                                                        $matches,
                                                                    );
                                                                    $lessonCount = $matches[1] ?? 1;
                                                                @endphp
                                                                <div class="add-on mt-2 d-flex align-items-center">
                                                                    <input type="radio" id="addon_{{ $addOn->id }}"
                                                                        name="addon_id" value="{{ $addOn->id }}"
                                                                        data-lesson-count="{{ $lessonCount }}">
                                                                    <label
                                                                        for="addon_{{ $addOn->id }}" class="ms-2">{{ $addOn->text }}</label>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="form-group mt-3">
                                        <h6>Choose Payment Type:</h6><br>
                                        <input type="radio" name="payment_type" value="full" required> Full Payment
                                        <input type="radio" name="payment_type" value="installment" required>
                                        Installment Payment
                                    </div>

                                    <div class="book-btn-wrapper" style="display: none; margin-top: 20px;">
                                        <button type="submit" class="btn btn-primary">Book Now</button>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>

            </section>
        </form>

    </div>



    <!------------------------------------------ Schedule Section End --------------------------------------------->



    <!------------------------------------------ Schedule Section Start --------------------------------------------->

    <section class="schedule-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="schedule-txt">
                        <h2>Flexible scheduling that works with your schedule "MONDAY-SUNDAY"</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- //Modal For Taking Date And Time For Extra Lessons --}}
    <div class="modal fade" id="multiLessonModal" tabindex="-1" role="dialog" aria-labelledby="multiLessonLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form id="multi-lesson-form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Schedule Remaining Lessons</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body" id="multi-lesson-body">
                        <!-- dynamic inputs go here -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="save-multi-lessons" class="btn btn-primary">Save Lessons</button>
                    </div>
                </div>
            </form>
        </div>
    </div>



    <!------------------------------------------ Schedule Section End --------------------------------------------->



    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCkdvu5kbrxJVoCPOvZvYhO-blCc5r6960&libraries=places">
    </script>


    <script>
        $(document).ready(function() {
            var dateToday = new Date();
            let failedAttempts = 0;

            // Initialize datepicker
            $("#datepicker").datepicker({
                prevText: '<i class="fa fa-fw fa-angle-left"></i>',
                nextText: '<i class="fa fa-fw fa-angle-right"></i>',
                minDate: dateToday,
                dayNamesMin: ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'],
                onSelect: function(dateText) {
                    $('p.bgText').text(dateText);
                    $('#appointment_date').val(dateText);
                    $('.calendly-wrapper').addClass('time-active');
                    $('.address-selection-wrapper, .instructor-selection-wrapper, .package-selection-wrapper')
                        .slideUp();
                }
            });

            // Time slot click handler
            $('.time-slot').on('click', function() {
                $('.time-slot').removeClass('active');
                $(this).addClass('active');
                var time = $(this).find('span').text();
                $('#appointment_time').val(time);
                $('.instructor-selection-wrapper, .package-selection-wrapper').slideUp();
                $('.address-selection-wrapper').slideDown();
            });

            // Confirm location button handler
            $('#confirmLocationBtn').on('click', function() {
                const date = $('#appointment_date').val();
                const time = $('#appointment_time').val();
                const lat = $('#pickup_lat').val();
                const lng = $('#pickup_lng').val();

                if (!lat || !lng) {
                    alert('Please select a valid location from the suggestions.');
                    return;
                }

                checkInstructorAvailability(date, time, lat, lng);
            });

            function checkInstructorAvailability(date, time, lat, lng) {
                $('.instructor-selection-wrapper').hide().html(
                    '<div class="text-center py-4"><i class="fas fa-spinner fa-spin"></i> Checking available instructors in your area...</div>'
                ).slideDown();

                $.ajax({
                    url: "{{ route('check.availability') }}",
                    type: "GET",
                    data: {
                        date,
                        time,
                        lat,
                        lng
                    },
                    success: function(response) {
                        $('.instructor-selection-wrapper').html('<h3>Select an Instructor</h3>');

                        if (response.zone_error) {
                            handleNoZone(date, time, response.message);
                            return;
                        }

                        if (response.count > 0) {
                            failedAttempts = 0;
                            displayInstructors(response.available_instructors, response.zone_name);
                        } else {
                            handleNoInstructors(date, time);
                        }
                    },
                    error: function() {
                        showError('Error loading instructors. Please try again.');
                    }
                });
            }

            function displayInstructors(instructors, zoneName) {
                let instructorList = $('<div class="instructor-list"></div>');

                instructors.forEach(instructorData => {
                    let instructor = instructorData.instructor;
                    let availability = instructorData.availability;

                    let instructorCard = $(`
            <div class="instructor-card" data-instructor-id="${instructor.id}" data-availability-id="${availability.id}">
                <img src="${instructor.image || '/images/default-instructor.jpg'}" alt="${instructor.f_name}">
                <div class="instructor-info">
                    <h5>${instructor.f_name} ${instructor.l_name}</h5>
                    <p>${instructor.certification || 'Driving Instructor'}</p>
                    <div class="availability-details">
                        <small>Available: ${formatTime(availability.time_slots[0].from_time)} - ${formatTime(availability.time_slots[0].to_time)}</small>
                        <small class="zone-info">Zone: ${zoneName}</small>
                    </div>
                </div>
                <button class="instructor-book-btn">Select</button>
            </div>
        `);

                    instructorCard.on('click', function() {
                        $('.instructor-card').removeClass('active');
                        $(this).addClass('active');
                        $('#appointment_instructor').val(instructor.id);
                        $('#appointment_availability').val(availability.id);
                        $('.package-selection-wrapper').slideDown();
                    });

                    instructorList.append(instructorCard);
                });

                $('.instructor-selection-wrapper').append(instructorList);
            }

            function handleNoInstructors(date, time) {
                failedAttempts++;
                $('.instructor-selection-wrapper').append(
                    '<div class="alert alert-warning">No instructors available in your area for this time slot. Please try a different time.</div>'
                );

                if ($('.check-all-btn').length === 0) {
                    $('.instructor-selection-wrapper').append(`
            <div class="text-center mt-3">
                <a href="/availability/all?date=${date}&time=${time}" 
                 class="btn btn-outline-primary check-all-btn">
                 Check All Availabilities on ${date}
                </a>
            </div>
        `);
                }
            }

            function handleNoZone(date, time, message) {
                $('.instructor-selection-wrapper').append(
                    `<div class="alert alert-danger">${message}</div>`
                );

                if ($('.check-all-btn').length === 0) {
                    $('.instructor-selection-wrapper').append(`
            <div class="text-center mt-3">
                <a href="/availability/all?date=${date}&time=${time}" 
                 class="btn btn-outline-primary check-all-btn">
                 Check All Availabilities on ${date}
                </a>
            </div>
        `);
                }
            }

            function showError(message) {
                $('.instructor-selection-wrapper').html(
                    `<div class="alert alert-danger">${message}</div>`
                );
            }

            // Helper function to format time (24h to 12h)
            function formatTime(timeString) {
                const time = timeString.split(':');
                let hours = parseInt(time[0]);
                const minutes = time[1];
                const ampm = hours >= 12 ? 'pm' : 'am';
                hours = hours % 12;
                hours = hours ? hours : 12;
                return hours + ':' + minutes + ampm;
            }

            $(document).on('change', 'input[name="package_id"]', function() {
                // Hide all add-ons first
                $('.add-ons').slideUp();

                // Show add-ons for selected package
                if ($(this).is(':checked')) {
                    $(this).closest('.package-card').find('.add-ons').slideDown();
                    $('.book-btn-wrapper').slideDown();
                }
            });

            // Form submission handler
            $('#appointmentForm').on('submit', function(e) {

                // Validate instructor selection
                if (!$('#appointment_instructor').val() || !$('#appointment_availability').val()) {
                    e.preventDefault();
                    showValidationError('Please select an instructor and time slot');
                    return;
                }

                // Validate package selection
                if (!$('input[name="package_id"]:checked').val()) {
                    e.preventDefault();
                    showValidationError('Please select a package before booking');
                    $('.package-selection-wrapper').css('border', '1px solid #dc3545');
                    return;
                } else {
                    $('.package-selection-wrapper').css('border', 'none');
                }
            });

            $(document).on('change', 'input[name="addon_id"]', function() {
                let lessonCount = parseInt($(this).data('lesson-count'));

                if (lessonCount > 1) {
                    openMultiLessonModal(lessonCount - 1);
                }
            });

            function openMultiLessonModal(extraLessonCount) {
                let html = '';
                for (let i = 1; i <= extraLessonCount; i++) {
                    html += `
            <div class="form-group">
                <label>Lesson ${i + 1} - Date</label>
                <input type="date" name="multi_dates[]" class="form-control" required>
                <label>Lesson ${i + 1} - Time</label>
                <input type="time" name="multi_times[]" class="form-control" required>
            </div>
        `;
                }
                $('#multi-lesson-body').html(html);
                $('#multiLessonModal').modal('show');
            }

            // Save multi-lesson times to hidden fields
            $('#save-multi-lessons').on('click', function() {
                const dates = $("input[name='multi_dates[]']").map(function() {
                    return $(this).val();
                }).get();
                const times = $("input[name='multi_times[]']").map(function() {
                    return $(this).val();
                }).get();

                // Append hidden inputs to form
                for (let i = 0; i < dates.length; i++) {
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'multi_lessons[' + i + '][date]',
                        value: dates[i]
                    }).appendTo('form');

                    $('<input>').attr({
                        type: 'hidden',
                        name: 'multi_lessons[' + i + '][time]',
                        value: times[i]
                    }).appendTo('form');
                }

                $('#multiLessonModal').modal('hide');
            });

            // Function to show validation errors
            function showValidationError(message) {
                // Remove any existing error messages
                $('.validation-error').remove();

                // Create and show new error message
                var errorDiv = $('<div class="validation-error">' + message + '</div>');
                $('button[type="submit"]').before(errorDiv);
                errorDiv.fadeIn();

                // Scroll to error message
                $('html, body').animate({
                    scrollTop: errorDiv.offset().top - 100
                }, 500);
            }

            // Show package selection when instructor is selected
            $(document).on('click', '.instructor-card', function() {
                $('.package-selection-wrapper').slideDown();
            });

            const prefilledDate = $('#appointment_date').val();
            const prefilledTime = $('#appointment_time').val();
            const prefilledInstructor = $('#appointment_instructor').val();
            const prefilledAvailability = $('#appointment_availability').val();

            if (prefilledDate && prefilledTime) {
                $('p.bgText').text(prefilledDate);
                $('.calendly-wrapper').addClass('time-active');

                $('.time-slot').each(function() {
                    const time = $(this).find('span').text().trim().toLowerCase().replace(/\s+/g, '');
                    const preTime = moment(prefilledTime, "HH:mm:ss").format("hh:mma");
                    if (time === preTime) {
                        $(this).addClass('active');
                    }
                });

                checkInstructorAvailability(prefilledDate, moment(prefilledTime, "HH:mm:ss").format("hh:mma"));

                setTimeout(() => {
                    $(`.instructor-card[data-instructor-id="${prefilledInstructor}"][data-availability-id="${prefilledAvailability}"]`)
                        .addClass('active');
                    $('#appointment_instructor').val(prefilledInstructor);
                    $('#appointment_availability').val(prefilledAvailability);
                    $('.package-selection-wrapper').slideDown();
                }, 2000);
            }
        });
    </script>

    <script>
        let map;
        let marker;

        function initMapAutocomplete() {
            const input = document.getElementById('pickup_address');
            const latInput = document.getElementById('pickup_lat');
            const lngInput = document.getElementById('pickup_lng');
            const confirmBtn = document.getElementById('confirmLocationBtn');

            const autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['geocode'],
                fields: ['geometry', 'formatted_address']
            });

            autocomplete.addListener('place_changed', function() {
                const place = autocomplete.getPlace();

                if (!place.geometry) {
                    confirmBtn.disabled = true;
                    alert('Please select a valid location from the suggestions.');
                    return;
                }

                const lat = place.geometry.location.lat();
                const lng = place.geometry.location.lng();

                latInput.value = lat;
                lngInput.value = lng;
                confirmBtn.disabled = false;
                showPickupMap(lat, lng);
            });
        }

        function showPickupMap(lat, lng) {
            const location = {
                lat,
                lng
            };
            const mapContainer = document.getElementById('pickup_map');

            mapContainer.style.display = 'block';

            if (!map) {
                map = new google.maps.Map(mapContainer, {
                    center: location,
                    zoom: 15
                });

                marker = new google.maps.Marker({
                    position: location,
                    map: map
                });
            } else {
                map.setCenter(location);
                marker.setPosition(location);
            }
        }

        // Initialize on load
        window.addEventListener('load', initMapAutocomplete);
    </script>


@endsection
