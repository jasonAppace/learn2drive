@extends('layout.web.master')

@section('content')

    {{-- Flash messages --}}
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

    <div class="map-warper overflow-hidden rounded">
        <div id="map" style="height: 500px; width: 100%;"></div>
    </div>





    <!-- Firebase -->
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-database-compat.js"></script>

    <script>
        let map, marker, routePath;
        const bookingId = @json($booking->id);
        let lastLat = null,
            lastLng = null;
        let isMapInitialized = false;
        const activeFirebaseRefs = {};
        const firebasePath = `locations/booking_${bookingId}`;

        // Initialize Firebase
        const firebaseConfig = {
            apiKey: "AIzaSyBZjmx-aY4i3vn44OVEu-ldm4WjbNpvXRk",
            authDomain: "learn2drive-cfc1b.firebaseapp.com",
            databaseURL: "https://learn2drive-cfc1b-default-rtdb.firebaseio.com",
            projectId: "learn2drive-cfc1b",
            storageBucket: "learn2drive-cfc1b.firebasestorage.app",
            messagingSenderId: "75370574482",
            appId: "1:75370574482:web:5291210a7207982b606c4b",
            measurementId: "G-Z4QP4LZ0PV"
        };

        // Initialize Firebase only once
        if (!firebase.apps.length) {
            firebase.initializeApp(firebaseConfig);
        }
        const db = firebase.database();

        function initMap() {
            try {
                // Default location (can be your business location or first received point)
                const defaultLocation = {
                    lat: 40.7128,
                    lng: -74.0060
                };

                map = new google.maps.Map(document.getElementById("map"), {
                    zoom: 15, // Higher zoom for better tracking
                    center: defaultLocation,
                    mapTypeId: google.maps.MapTypeId.ROADMAP,
                    streetViewControl: false,
                    fullscreenControl: true
                });

                marker = new google.maps.Marker({
                    position: defaultLocation,
                    map: map,
                    title: "Instructor Location",
                    draggable: false,
                    icon: {
                        path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
                        scale: 6,
                        rotation: 0,
                        fillColor: '#4285F4',
                        fillOpacity: 1,
                        strokeColor: '#ffffff',
                        strokeWeight: 2,
                        anchor: new google.maps.Point(0, 2)
                    }
                });

                // Route polyline (for path tracking)
                routePath = new google.maps.Polyline({
                    path: [],
                    geodesic: true,
                    strokeColor: '#FF0000',
                    strokeOpacity: 1.0,
                    strokeWeight: 4, // Thicker line for better visibility
                    map: map
                });

                setupFirebaseListener();
                isMapInitialized = true;

            } catch (error) {
                console.error("Error initializing map:", error);
                alert("Error initializing map. Please check console for details.");
            }
        }

        function setupFirebaseListener() {
            try {
                const ref = db.ref(firebasePath);

                // Remove any existing listener
                if (activeFirebaseRefs[firebasePath]) {
                    activeFirebaseRefs[firebasePath].off();
                }
                activeFirebaseRefs[firebasePath] = ref;

                ref.on('value', snapshot => {
                    try {
                        const data = snapshot.val();

                        if (!data) {
                            console.warn('No data received from Firebase');
                            return;
                        }

                        let points = [];

                        if (data.lat && data.lng) {
                            // Single point format
                            points = [{
                                lat: parseFloat(data.lat),
                                lng: parseFloat(data.lng)
                            }];
                        } else {
                            // Collection format
                            points = Object.values(data)
                                .filter(p => p && p.lat && p.lng && !isNaN(p.lat) && !isNaN(p.lng))
                                .map(p => ({
                                    lat: parseFloat(p.lat),
                                    lng: parseFloat(p.lng)
                                }));
                        }

                        if (points.length === 0) {
                            console.warn('No valid coordinates found in data');
                            return;
                        }

                        updateMapWithNewPoints(points);

                    } catch (error) {
                        console.error("Error processing Firebase data:", error);
                    }
                }, error => {
                    console.error("Firebase listener error:", error);
                });

            } catch (error) {
                console.error("Error setting up Firebase listener:", error);
            }
        }

        function updateMapWithNewPoints(points) {
            const maxPoints = 200; // Increased limit for smoother paths
            const trimmedCoords = points.slice(-maxPoints);

            // Update the path
            routePath.setPath(trimmedCoords);

            const latestPoint = trimmedCoords[trimmedCoords.length - 1];

            // Skip if no movement
            if (latestPoint.lat === lastLat && latestPoint.lng === lastLng) {
                return;
            }

            lastLat = latestPoint.lat;
            lastLng = latestPoint.lng;

            // Calculate heading if we have previous points
            if (trimmedCoords.length >= 2) {
                const previousPoint = trimmedCoords[trimmedCoords.length - 2];
                const heading = google.maps.geometry.spherical.computeHeading(
                    new google.maps.LatLng(previousPoint.lat, previousPoint.lng),
                    new google.maps.LatLng(latestPoint.lat, latestPoint.lng)
                );

                // Update marker rotation
                const icon = {
                    url: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
                    scaledSize: new google.maps.Size(40, 40),
                    anchor: new google.maps.Point(20, 20),
                    rotation: heading
                };
                marker.setIcon(icon);
            }

            // Smooth animation to new position
            animateMarkerTo(marker, latestPoint);

            // Auto-center map if point is near edge
            const bounds = new google.maps.LatLngBounds();
            trimmedCoords.forEach(coord => bounds.extend(coord));

            // Check if latest point is within current viewport
            if (!map.getBounds().contains(new google.maps.LatLng(latestPoint.lat, latestPoint.lng))) {
                // Either pan smoothly or fit bounds
                if (trimmedCoords.length > 10) {
                    map.fitBounds(bounds);
                } else {
                    map.panTo(latestPoint);
                }
            }
        }

        function animateMarkerTo(marker, newPosition) {
            const duration = 1000; // 1 second animation
            const startPosition = marker.getPosition();
            const startTime = new Date().getTime();

            const animateStep = () => {
                const elapsed = new Date().getTime() - startTime;
                const fraction = elapsed / duration;

                if (fraction >= 1) {
                    marker.setPosition(newPosition);
                    return;
                }

                // Linear interpolation
                const lat = startPosition.lat() + (newPosition.lat - startPosition.lat()) * fraction;
                const lng = startPosition.lng() + (newPosition.lng - startPosition.lng()) * fraction;

                marker.setPosition({
                    lat,
                    lng
                });

                if (fraction < 1) {
                    requestAnimationFrame(animateStep);
                }
            };

            animateStep();
        }

        // More reliable initialization
        function initializeApp() {
            if (!window.google || !google.maps) {
                // Load Google Maps script if not already loaded
                if (!document.getElementById('google-maps-script')) {
                    const script = document.createElement('script');
                    script.id = 'google-maps-script';
                    script.src =
                        `https://maps.googleapis.com/maps/api/js?key=AIzaSyCkdvu5kbrxJVoCPOvZvYhO-blCc5r6960&libraries=geometry&callback=initMap`;
                    script.async = true;
                    script.defer = true;
                    document.head.appendChild(script);
                } else {
                    // Script is loaded but google not available yet, retry
                    setTimeout(initializeApp, 100);
                }
            } else {
                initMap();
            }
        }

        // Start initialization when DOM is ready
        document.addEventListener('DOMContentLoaded', initializeApp);

        // Clean up Firebase listeners when page unloads
        window.addEventListener('beforeunload', () => {
            Object.keys(activeFirebaseRefs).forEach(path => {
                activeFirebaseRefs[path].off();
            });
        });
    </script>

@endsection
