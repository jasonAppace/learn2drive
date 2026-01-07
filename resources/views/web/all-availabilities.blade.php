@extends('layout.web.master')

@section('content')

    <div class="container">
        <h3>All Instructor Availabilities on {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</h3>

        @forelse($availabilities as $availability)
            <div class="card my-3">
                <div class="card-body">
                  <h5>{{ $availability['instructor']['f_name'] }} {{ $availability['instructor']['l_name'] }}</h5>
                    <p>{{ $availability['instructor']['certification'] ?? 'Driving Instructor' }}</p>
                    <p><strong>Date:</strong>
                        {{ \Carbon\Carbon::parse($availability['availability']['date'])->format('D, M j') }}</p>
                    <p><strong>Available Slots:</strong></p>
                    <ul class="list-group">
                        @foreach ($availability['availability']['time_slots'] as $slot)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>
                                    {{ \Carbon\Carbon::parse($slot['from_time'])->format('h:i A') }} -
                                    {{ \Carbon\Carbon::parse($slot['to_time'])->format('h:i A') }}
                                </span>
                                <form action="{{ route('booking.form') }}" method="GET">
                                    <input type="hidden" name="date" value="{{ $availability['availability']['date'] }}">
                                    <input type="hidden" name="from_time" value="{{ $slot['from_time'] }}">
                                    <input type="hidden" name="instructor_id"
                                        value="{{ $availability['instructor']['id'] }}">
                                    <input type="hidden" name="availability_id"
                                        value="{{ $availability['availability']['id'] }}">
                                    <button type="submit" class="btn btn-primary btn-sm">Book Now</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @empty
            <p>No instructors available on this date.</p>
        @endforelse
    </div>





@endsection
