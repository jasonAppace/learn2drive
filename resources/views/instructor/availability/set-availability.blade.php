@extends('layout.instructor.master')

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

    <div class="">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="   pe-3" style="font-size: 20px;">Set Availability</div>
            <div class="ms-auto">
            </div>
        </div>
        <!--end breadcrumb-->
        <hr>
    </div>

    <form action="{{ route('store.availability') }}" method="POST">
        @csrf

        <section class="calendly-wrapper">
            <div class="containers">
                <div class="d-flex">
                    <!-- Date Picker -->
                    <div class="col">
                        <div class="calender-wrapper">
                            <h3>Select a Date</h3>
                            <div id="datepicker"></div>
                            <input type="hidden" name="date" id="selected-date" required>
                        </div>
                    </div>

                    <!-- Slot Time Inputs -->
                    <div class="col tim-col">
                        <div class="wrapper-time w-100">
                            <p class="bgText"></p>

                            <div id="dynamic-slots"></div>

                            <button type="button" class="btn btn-sm btn-primary mt-2" id="add-slot-btn">+ Add Slot</button>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-4 mb-4">
                    <button type="submit" class="btn btn-success px-5 py-2">Save Availability</button>
                </div>
            </div>
        </section>
    </form>





    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js"></script>

    <script>
        $(document).ready(function() {
            const dateToday = new Date();

            $("#datepicker").datepicker({
                prevText: '<i class="fa fa-fw fa-angle-left"></i>',
                nextText: '<i class="fa fa-fw fa-angle-right"></i>',
                minDate: dateToday,
                dayNamesMin: ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'],
                onSelect: function() {
                    const selectedDate = $(this).datepicker("getDate");
                    const formatted = $.datepicker.formatDate("yy-mm-dd", selectedDate);
                    $('#selected-date').val(formatted);

                    const display = $.datepicker.formatDate("MM dd, yy", selectedDate);
                    $('p.bgText').text(display);
                    $('.calendly-wrapper').addClass('time-active');

                    // Clear existing slots on new date selection
                    $('#dynamic-slots').html('');
                    addSlot(); // Add one slot by default
                }
            });

            // Add new slot function
            function addSlot() {
                const index = $('#dynamic-slots .slot-group').length;
                const html = `
                <div class="slot-group d-flex align-items-center gap-2 mb-2">
                    <label>From:</label>
                    <input type="time" name="slots[${index}][from]" class="form-control" required>
                    <label>To:</label>
                    <input type="time" name="slots[${index}][to]" class="form-control" required>
                    <button type="button" class="btn btn-danger btn-sm remove-slot">Remove</button>
                </div>
            `;
                $('#dynamic-slots').append(html);
            }

            // Add Slot Button
            $('#add-slot-btn').click(function() {
                addSlot();
            });

            // Remove Slot
            $(document).on('click', '.remove-slot', function() {
                $(this).closest('.slot-group').remove();
            });
        });
    </script>




    {{-- This Commented Code Is To Set Availability Date Wise --}}
    {{-- <form action="{{ route('store.availability') }}" method="POST">
        @csrf
        <div class="container mt-4">
            <h2>Set Availability</h2>
            <p>Select specific dates and set available time slots.</p>

            <div id="availability-container">
                <!-- Availability Date Block Template Will Appear Here -->
            </div>

            <button type="button" class="btn btn-primary my-3" id="add-date-btn">+ Add Date</button>

            <div class="text-center">
                <button type="submit" class="btn btn-success">Save Availability</button>
            </div>
        </div>
    </form> --}}

    {{-- <script>
        $(document).ready(function() {
            let dateCount = 0;

            $('#add-date-btn').click(function() {
                dateCount++;
                const html = `
                <div class="date-block card p-3 mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <label><strong>Date:</strong></label>
                        <input type="date" name="availability[${dateCount}][date]" class="form-control w-25" required>
                        <button type="button" class="btn btn-danger btn-sm remove-date-btn">Remove Date</button>
                    </div>
                    <div class="slots-container mt-3"></div>
                    <button type="button" class="btn btn-secondary add-slot-btn mt-2">+ Add Slot</button>
                </div>
            `;
                $('#availability-container').append(html);
            });

            // Add slot inside a date
            $(document).on('click', '.add-slot-btn', function() {
                const parent = $(this).closest('.date-block');
                const slotsContainer = parent.find('.slots-container');
                const slotIndex = slotsContainer.children('.slot').length + 1;
                const dateIndex = parent.find('input[type="date"]').attr('name').match(/\d+/)[0];

                const slotHtml = `
                <div class="slot d-flex align-items-center gap-2 mb-2">
                    <label class="mb-0">Slot ${slotIndex}:</label>
                    <input type="time" name="availability[${dateIndex}][slots][${slotIndex}][from]" class="form-control" required>
                    <span>To</span>
                    <input type="time" name="availability[${dateIndex}][slots][${slotIndex}][to]" class="form-control" required>
                    <button type="button" class="btn btn-danger btn-sm remove-slot-btn">Remove</button>
                </div>
            `;
                slotsContainer.append(slotHtml);
            });

            // Remove slot
            $(document).on('click', '.remove-slot-btn', function() {
                $(this).closest('.slot').remove();
            });

            // Remove entire date block
            $(document).on('click', '.remove-date-btn', function() {
                $(this).closest('.date-block').remove();
            });
        });
    </script> --}}




    {{-- This Commented Code Is To Set Availability Day Wise --}}
    {{-- 
    <form action="{{ route('store.availability') }}" method="POST">
        @csrf
        <div class="row">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="packages-head">
                            <h2>Set Availability</h2>
                            <p>Simply enter your availability dates and times.</p>
                        </div>
                    </div>
                </div>

                @php
                    $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                @endphp

                <div class="row">
                    <div class="col-lg-12">
                        <div class="day-block">
                            @foreach ($days as $day)
                                <div class="day-block mb-4" id="{{ $day }}">
                                    <h4 class="text-capitalize">{{ $day }}</h4>
                                    <div class="slots-container mt-3"></div>
                                    <button type="button" class="theme_btn add-slot-btn btn mt-2">+ Add Slot</button>
                                    <hr>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success">Save Availability</button>
                    </div>

                </div>
            </div>
        </div>
    </form> --}}


    {{-- <script>
        $(document).ready(function() {
            $(".add-slot-btn").click(function() {
                const parent = $(this).closest('.day-block');
                const slotsContainer = parent.find('.slots-container');
                const slotCount = slotsContainer.children('.slot').length + 1;
                const day = parent.attr('id');

                const slotHtml = `
                <div class="slot slot-time d-flex align-items-center gap-2 mb-2">
                    <label class="slot-label mb-0">Slot ${slotCount}:</label>
                    <div class="slot-time w-50 d-flex gap-2">
                        <input type="time" name="availability[${day}][${slotCount}][from]" class="form-control" required>
                        <span style="width: 50px;">To</span>
                        <input type="time" name="availability[${day}][${slotCount}][to]" class="form-control" required>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm remove-slot-btn">Remove</button>
                </div>
            `;

                slotsContainer.append(slotHtml);
            });

            $(document).on('click', '.remove-slot-btn', function() {
                $(this).closest('.slot').remove();
            });
        });
    </script> --}}


@endsection
