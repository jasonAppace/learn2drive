@extends('layout.web.master')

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
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header text-white" style="background: #ff691b;">
                        <h4 class="mb-0" style="color: #fff">Complete Your Booking</h4>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Booking Summary</h5>

                        <div class="booking-details mb-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Date:</strong>
                                        {{ \Carbon\Carbon::parse($bookingData['date'])->format('l, F j, Y') }}</p>
                                    <p><strong>Time:</strong>
                                        {{ \Carbon\Carbon::parse($bookingData['time'])->format('g:i A') }}</p>
                                    <p><strong>Pick Up Location:</strong> {{ $bookingData['pickup_address'] }}</p>
                                    <p><strong>Instructor:</strong> {{ $instructor->f_name . ' ' . $instructor->l_name }}
                                    </p>

                                    {{-- Show zone details if instructor has one --}}
                                    @if ($instructor->zone)
                                        <p><strong>Zone:</strong> {{ $instructor->zone->name }}</p>
                                        @if (!empty($instructor->zone->description))
                                            <p><small class="text-muted">{{ $instructor->zone->description }}</small></p>
                                        @endif

                                        {{-- Zone Map --}}
                                        <div id="map-section" style="margin-top:10px;">
                                            <div id="map-canvas" style="width:100%;height:300px;border-radius:8px;"></div>
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <p><strong>Package:</strong> {{ $package->title }}</p>
                                    @if ($addon)
                                        <p><strong>Add-on:</strong> {{ $addon->text }}</p>
                                        @php
                                            // Extract price using regex
                                            preg_match('/\$([0-9]+(?:\.[0-9]{1,2})?)/', $addon->text, $matches);
                                            $price = $matches[1] ?? null;
                                        @endphp

                                        @if ($price)
                                            <p><strong>Payment Amount:</strong> ${{ $price }}</p>
                                        @endif
                                    @endif
                                    <p><strong>Payment Type:</strong> {{ ucfirst($bookingData['payment_type']) }}</p>
                                </div>
                            </div>


                            @if (isset($bookingData['multi_lessons']))
                                <div class="mt-3">
                                    <h6>Additional Lessons:</h6>
                                    <ul class="list-group">
                                        @foreach ($bookingData['multi_lessons'] as $lesson)
                                            <li class="list-group-item">
                                                {{ \Carbon\Carbon::parse($lesson['date'])->format('M j') }} at
                                                {{ \Carbon\Carbon::parse($lesson['time'])->format('g:i A') }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <form action="{{ route('appointment.store') }}" method="post">
                            @csrf
                            <!-- Hidden fields for all booking data -->
                            @foreach ($bookingData as $key => $value)
                                @if (!is_array($value))
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endif
                            @endforeach

                            <!-- Handle multi-lesson data -->
                            @if (isset($bookingData['multi_lessons']))
                                @foreach ($bookingData['multi_lessons'] as $index => $lesson)
                                    <input type="hidden" name="multi_lessons[{{ $index }}][date]"
                                        value="{{ $lesson['date'] }}">
                                    <input type="hidden" name="multi_lessons[{{ $index }}][time]"
                                        value="{{ $lesson['time'] }}">
                                @endforeach
                            @endif

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-lg" style="background: #ff691b; color: #fff;">
                                    <i class="fas fa-calendar-check me-2"></i> Confirm Booking
                                </button>
                                <a href="{{ route('web.appointment') }}" class="btn btn-outline-secondary"
                                    style="background: #ff691b; color: #fff;">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Load Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCkdvu5kbrxJVoCPOvZvYhO-blCc5r6960"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            loadZone({{ $instructor->zone->id }});
        });

        let map;
        let marker;
        let lastPolygon;

        function loadZone(zoneId) {
            const url = `{{ route('get.zone.data', ':id') }}`.replace(':id', zoneId);

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (!data.center || !data.center.match(/POINT\((-?\d+\.\d+) (-?\d+\.\d+)\)/)) {
                        console.warn("This zone has no center point defined.");
                        return;
                    }

                    const coords = data.center.match(/POINT\((-?\d+\.\d+) (-?\d+\.\d+)\)/);
                    const lng = parseFloat(coords[1]);
                    const lat = parseFloat(coords[2]);

                    const mapOptions = {
                        zoom: 10,
                        center: {
                            lat,
                            lng
                        },
                        mapTypeId: google.maps.MapTypeId.ROADMAP,
                        zoomControl: true,
                        mapTypeControl: false,
                        streetViewControl: false,
                        fullscreenControl: true
                    };

                    map = new google.maps.Map(document.getElementById("map-canvas"), mapOptions);

                    marker = new google.maps.Marker({
                        position: {
                            lat,
                            lng
                        },
                        map: map,
                        title: "Zone Center",
                        draggable: false
                    });

                    if (lastPolygon) {
                        lastPolygon.setMap(null);
                    }

                    const polygonCoordinates = data.coordinates.map(coord => ({
                        lat: coord[1],
                        lng: coord[0]
                    }));

                    lastPolygon = new google.maps.Polygon({
                        paths: polygonCoordinates,
                        strokeColor: "#FF0000",
                        strokeOpacity: 0.8,
                        strokeWeight: 2,
                        fillColor: "#004dff",
                        fillOpacity: 0.35,
                        editable: false,
                        map: map
                    });

                    map.fitBounds(getPolygonBounds(lastPolygon));
                })
                .catch(error => {
                    console.error("Failed to load zone data:", error);
                });
        }

        function getPolygonBounds(polygon) {
            const bounds = new google.maps.LatLngBounds();
            polygon.getPath().forEach((element) => bounds.extend(element));
            return bounds;
        }
    </script>

@endsection
