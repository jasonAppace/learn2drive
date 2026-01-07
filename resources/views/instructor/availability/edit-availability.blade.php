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
    <div class="">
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
            <div class="   pe-3" style="font-size: 20px;">Edit Availability</div>
            <div class="ms-auto">
            </div>
        </div>
        <!--end breadcrumb-->
        <hr>
    </div>


    <div class="row">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="packages-head">
                        <h2>Edit Availability</h2>
                        <p>Simply enter your availability dates and times.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="day-block">

                        <form action="{{ route('update.availability', $availability->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="date" value="{{ $availability->date }}">
                            <div class="row" id="slots-container">
                                @foreach ($availability->timeSlots as $index => $slot)
                                    <div class="col-md-6 mb-3 slot-row">
                                        <label>From Time</label>
                                        <input type="time" name="time_slots[{{ $index }}][from_time]"
                                            class="form-control" value="{{ $slot->from_time }}" required>

                                        <label>To Time</label>
                                        <input type="time" name="time_slots[{{ $index }}][to_time]"
                                            class="form-control" value="{{ $slot->to_time }}" required>

                                        <input type="hidden" name="time_slots[{{ $index }}][id]"
                                            value="{{ $slot->id }}">

                                        <button type="button"
                                            class="btn btn-danger btn-sm mt-2 remove-slot-btn">Remove</button>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mb-3">
                                <button type="button" class="btn btn-secondary" id="add-slot-btn">+ Add Slot</button>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Availability</button>
                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        let slotIndex = {{ $availability->timeSlots->count() }};

        document.getElementById('add-slot-btn').addEventListener('click', function() {
            const container = document.getElementById('slots-container');

            const html = `
            <div class="col-md-6 mb-3 slot-row">
                <label>From Time</label>
                <input type="time" name="time_slots[${slotIndex}][from_time]" class="form-control" required>

                <label>To Time</label>
                <input type="time" name="time_slots[${slotIndex}][to_time]" class="form-control" required>

                <button type="button" class="btn btn-danger btn-sm mt-2 remove-slot-btn">Remove</button>
            </div>
            `;

            container.insertAdjacentHTML('beforeend', html);
            slotIndex++;
        });

        // Remove time slot on button click
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-slot-btn')) {
                e.target.closest('.slot-row').remove();
            }
        });
    </script>

@endsection
