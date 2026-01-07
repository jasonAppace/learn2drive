@extends('layout.web.master')

@section('content')
    <!------------------------------------------ Register Section Start ------------------------------------------->

    <section class="register-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 centerCol">
                    <h2 class="regis-head">Instructor Register Form</h2>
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


                    <div class="row">
                        <div class="col-lg-12">
                            <div class="register-main">
                                <div class="registration-form">
                                    <form action="{{ route('instructor.register') }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label>Email</label>
                                                <input type="email" name="email" value="{{ old('email') }}"
                                                    placeholder="*Email">
                                                @error('email')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>First Name</label>
                                                <input type="text" name="f_name" value="{{ old('f_name') }}"
                                                    placeholder="*First Name">
                                                @error('f_name')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Last Name</label>
                                                <input type="text" name="l_name" value="{{ old('l_name') }}"
                                                    placeholder="*Last Name">
                                                @error('l_name')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="upload-regist">
                                                    <label class="upload-p">Instructor Image</label>
                                                    <div class="upload-container">
                                                        <div class="image-preview"></div>
                                                        <div class="buttons">
                                                            <label for="fileInput1" class="upload-btn">Upload</label>
                                                            <button class="remove-btn" type="button"
                                                                onclick="removeImage(this)">Remove</button>
                                                            <input type="file" name="image" id="fileInput1"
                                                                class="file-input" accept="image/*"
                                                                onchange="previewImage(event)">
                                                        </div>
                                                    </div>
                                                    @error('image')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Date Of Birth</label>
                                                <input type="date" name="dob" id="dob"
                                                    value="{{ old('dob') }}">
                                                @error('dob')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Phone Number</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" style="gap: 6px; align-items: center;">
                                                        <img src="https://flagcdn.com/20x15/us.png"
                                                            srcset="https://flagcdn.com/40x30/us.png 2x,
                                                            https://flagcdn.com/60x45/us.png 3x"
                                                            width="20" height="15" alt="United States"
                                                            style="vertical-align: middle;">
                                                        +1
                                                    </span>
                                                    <input type="text" name="phone" class="form-control" id="usPhone"
                                                        placeholder="123-456-7890" maxlength="12"
                                                        value="{{ old('phone') }}">
                                                </div>
                                                @error('phone')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Address</label>
                                                <input type="text" name="address" value="{{ old('address') }}">
                                                @error('address')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Driving License Number</label>
                                                <input type="text" name="license_number"
                                                    value="{{ old('license_number') }}">
                                                @error('license_number')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Driving License Expiry Date</label>
                                                <input type="date" name="license_expiry"
                                                    value="{{ old('license_expiry') }}">
                                                @error('license_expiry')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Issuing Authority</label>
                                                <select name="issuing_authority">
                                                    <option value="">Select</option>
                                                    <option value="DMV"
                                                        {{ old('issuing_authority') == 'DMV' ? 'selected' : '' }}>DMV
                                                    </option>
                                                    <option value="Driving Standard Agency"
                                                        {{ old('issuing_authority') == 'Driving Standard Agency' ? 'selected' : '' }}>
                                                        Driving Standard Agency</option>
                                                </select>
                                                @error('issuing_authority')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Certifications</label>
                                                <select name="certification">
                                                    <option value="">Select</option>
                                                    <option value="First Aid"
                                                        {{ old('certification') == 'First Aid' ? 'selected' : '' }}>First
                                                        Aid</option>
                                                    <option value="Defensive Driving"
                                                        {{ old('certification') == 'Defensive Driving' ? 'selected' : '' }}>
                                                        Defensive Driving</option>
                                                </select>
                                                @error('certification')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Experience In Years</label>
                                                <input type="number" name="experience_years"
                                                    value="{{ old('experience_years') }}">
                                                @error('experience_years')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Vehicle Types Certified To Teach</label>
                                                <select name="vehicle_type">
                                                    <option value="">Select</option>
                                                    <option value="Manual"
                                                        {{ old('vehicle_type') == 'Manual' ? 'selected' : '' }}>Manual
                                                    </option>
                                                    <option value="Automatic"
                                                        {{ old('vehicle_type') == 'Automatic' ? 'selected' : '' }}>
                                                        Automatic</option>
                                                    <option value="Motorcycle"
                                                        {{ old('vehicle_type') == 'Motorcycle' ? 'selected' : '' }}>
                                                        Motorcycle</option>
                                                </select>
                                                @error('vehicle_type')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Specializations</label>
                                                <select name="specialization">
                                                    <option value="">Select</option>
                                                    <option value="Beginner"
                                                        {{ old('specialization') == 'Beginner' ? 'selected' : '' }}>
                                                        Beginner</option>
                                                    <option value="Advanced"
                                                        {{ old('specialization') == 'Advanced' ? 'selected' : '' }}>
                                                        Advanced</option>
                                                    <option value="Defensive Driving"
                                                        {{ old('specialization') == 'Defensive Driving' ? 'selected' : '' }}>
                                                        Defensive Driving</option>
                                                    <option value="Commercial"
                                                        {{ old('specialization') == 'Commercial' ? 'selected' : '' }}>
                                                        Commercial License</option>
                                                </select>
                                                @error('specialization')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="zone_id">Zone</label>
                                                <select name="zone_id" class="form-control" required
                                                    onchange="loadZone(this.value)">
                                                    <option value="">Select Zone</option>
                                                    @foreach ($zones as $zone)
                                                        <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('zone_id')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <!-- Map Container -->
                                            <div class="col-12 mt-3" id="map-section" style="display: none;">
                                                <div id="map-canvas" style="height: 400px; width: 100%;"></div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Select Package</label>
                                                <select name="packages_pricing" class="form-control">
                                                    <option value="">Select Package</option>
                                                    @foreach ($packages as $package)
                                                        <option value="{{ $package->id }}"
                                                            {{ old('packages_pricing') == $package->id ? 'selected' : '' }}>
                                                            {{ $package->title }} -
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('packages_pricing')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="upload-regist">
                                                    <label class="upload-p">Proof of Identity (Driver’s License,
                                                        Passport)</label>
                                                    <div class="upload-container">
                                                        <div class="image-preview"></div>
                                                        <div class="buttons">
                                                            <label for="fileInput2" class="upload-btn">Upload</label>
                                                            <button class="remove-btn" type="button"
                                                                onclick="removeImage(this)">Remove</button>
                                                            <input type="file" name="license" id="fileInput2"
                                                                class="file-input" accept="image/*"
                                                                onchange="previewImage(event)">
                                                            @error('license')
                                                                <span class="text-danger small">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="col-lg-6 mt-4">
                                                <label for="payment_method">Select Payment Method</label>
                                                <select name="payment_method" id="payment_method" class="form-control">
                                                    <option value="" disabled
                                                        {{ old('payment_method') ? '' : 'selected' }}>Select a method
                                                    </option>
                                                    <option value="Credit Card"
                                                        {{ old('payment_method') == 'Credit Card' ? 'selected' : '' }}>
                                                        Credit Card</option>
                                                    <option value="Debit Card"
                                                        {{ old('payment_method') == 'Debit Card' ? 'selected' : '' }}>Debit
                                                        Card</option>
                                                    <option value="PayPal"
                                                        {{ old('payment_method') == 'PayPal' ? 'selected' : '' }}>PayPal
                                                    </option>
                                                    <option value="Zelle"
                                                        {{ old('payment_method') == 'Zelle' ? 'selected' : '' }}>Zelle
                                                    </option>
                                                    <option value="Venmo"
                                                        {{ old('payment_method') == 'Venmo' ? 'selected' : '' }}>Venmo
                                                    </option>
                                                    <option value="Cash App"
                                                        {{ old('payment_method') == 'Cash App' ? 'selected' : '' }}>Cash
                                                        App</option>
                                                    <option value="Bank Transfer (ACH)"
                                                        {{ old('payment_method') == 'Bank Transfer (ACH)' ? 'selected' : '' }}>
                                                        Bank Transfer (ACH)</option>
                                                    <option value="Check"
                                                        {{ old('payment_method') == 'Check' ? 'selected' : '' }}>Check
                                                    </option>
                                                    <option value="Cash"
                                                        {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash
                                                    </option>
                                                    <option value="Other"
                                                        {{ old('payment_method') == 'Other' ? 'selected' : '' }}>Other
                                                    </option>
                                                </select>
                                                @error('payment_method')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>


                                            <div class="col-lg-6">
                                                <label>Bank Name</label>
                                                <input type="text" name="bank_info" value="{{ old('bank_info') }}">
                                                @error('bank_info')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Account Number</label>
                                                <input type="text" name="bank_account_info"
                                                    value="{{ old('bank_account_info') }}">
                                                @error('bank_account_info')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Password</label>
                                                <input type="password" name="password">
                                                @error('password')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>Confirm Password</label>
                                                <input type="password" name="password_confirmation">
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="register-last-btn">
                                                        <button>register</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>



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

    <!------------------------------------------ Schedule Section End --------------------------------------------->

    <!-- Load Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCkdvu5kbrxJVoCPOvZvYhO-blCc5r6960"></script>

    <script>
        let map;
        let marker;
        let lastPolygon;

        function loadZone(zoneId) {
            const url = `{{ route('get.zone.data', ':id') }}`.replace(':id', zoneId);

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('map-section').style.display = 'block';

                    if (!data.center || !data.center.match(/POINT\((-?\d+\.\d+) (-?\d+\.\d+)\)/)) {
                        alert("This zone has no center point defined.");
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
                    alert("Something went wrong while fetching zone data.");
                });
        }

        function getPolygonBounds(polygon) {
            const bounds = new google.maps.LatLngBounds();
            polygon.getPath().forEach((element) => bounds.extend(element));
            return bounds;
        }
    </script>



    {{-- Script Is To Restrict Instructor Not Less Then 18 Years --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dobInput = document.getElementById("dob");
            if (dobInput) {
                const today = new Date();
                const eighteenYearsAgo = new Date(
                    today.getFullYear() - 18,
                    today.getMonth(),
                    today.getDate()
                );
                dobInput.max = eighteenYearsAgo.toISOString().split("T")[0];
            }
        });
    </script>

    {{-- Script Is To Add - Automatically After 3 Digits --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const phoneInput = document.getElementById('usPhone');

            phoneInput.addEventListener('input', function(e) {
                let value = this.value.replace(/\D/g, ''); // Remove all non-digits

                if (value.length > 3 && value.length <= 6) {
                    value = value.slice(0, 3) + '-' + value.slice(3);
                } else if (value.length > 6) {
                    value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
                }

                this.value = value;
            });
        });
    </script>

    <script>
        document.querySelectorAll('.viewPass').forEach(viewPass => {
            const eyeOpen = viewPass.querySelector('.fa-eye');
            const eyeSlash = viewPass.querySelector('.fa-eye-slash');
            const passwordInput = viewPass.querySelector('input');

            eyeOpen.addEventListener('click', function() {
                passwordInput.type = 'text';
                eyeOpen.classList.add('d-none');
                eyeSlash.classList.remove('d-none');
            });

            eyeSlash.addEventListener('click', function() {
                passwordInput.type = 'password';
                eyeSlash.classList.add('d-none');
                eyeOpen.classList.remove('d-none');
            });
        });
    </script>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const reader = new FileReader();
            const uploadContainer = event.target.closest('.upload-container');

            reader.onload = function() {
                const img = document.createElement('img');
                img.src = reader.result;
                const preview = uploadContainer.querySelector('.image-preview');
                preview.innerHTML = '';
                preview.appendChild(img);
                preview.style.display = 'block';
                uploadContainer.querySelector('.remove-btn').style.display = 'block';
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        }

        function removeImage(button) {
            const uploadContainer = button.closest('.upload-container');
            const preview = uploadContainer.querySelector('.image-preview');
            const fileInput = uploadContainer.querySelector('input[type="file"]');

            preview.innerHTML = '';
            preview.style.display = 'none';
            fileInput.value = '';
            button.style.display = 'none';
        }
    </script>

    <!-- Code injected by live-server -->
    <script>
        // <![CDATA[  <-- For SVG support
        if ('WebSocket' in window) {
            (function() {
                function refreshCSS() {
                    var sheets = [].slice.call(document.getElementsByTagName("link"));
                    var head = document.getElementsByTagName("head")[0];
                    for (var i = 0; i < sheets.length; ++i) {
                        var elem = sheets[i];
                        var parent = elem.parentElement || head;
                        parent.removeChild(elem);
                        var rel = elem.rel;
                        if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() ==
                            "stylesheet") {
                            var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
                            elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date()
                                .valueOf());
                        }
                        parent.appendChild(elem);
                    }
                }
                var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
                var address = protocol + window.location.host + window.location.pathname + '/ws';
                var socket = new WebSocket(address);
                socket.onmessage = function(msg) {
                    if (msg.data == 'reload') window.location.reload();
                    else if (msg.data == 'refreshcss') refreshCSS();
                };
                if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
                    console.log('Live reload enabled.');
                    sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
                }
            })();
        } else {
            console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
        }
        // ]]>
    </script>

    <script>
        function showTab(tabId) {
            // Sab tabs ko hide karo
            document.querySelectorAll('.tab-content').forEach(function(tab) {
                tab.classList.remove('active');
            });
            // Sirf selected tab ko show karo
            document.getElementById(tabId).classList.add('active');
        }
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dobInput = document.getElementById('dob-input');
            const calendarDropdown = document.getElementById('calendar-dropdown');
            const calendarDays = document.getElementById('calendar-days');
            const monthYear = document.querySelector('.month-year');
            const prevMonthBtn = document.querySelector('.prev-month');
            const nextMonthBtn = document.querySelector('.next-month');

            let currentDate = new Date();
            let selectedDate = null;

            // Show/hide calendar
            dobInput.addEventListener('click', function() {
                calendarDropdown.style.display = calendarDropdown.style.display === 'block' ? 'none' :
                    'block';
                renderCalendar();
            });

            // Close calendar when clicking outside
            document.addEventListener('click', function(e) {
                if (!dobInput.contains(e.target) && !calendarDropdown.contains(e.target)) {
                    calendarDropdown.style.display = 'none';
                }
            });

            // Navigation between months
            prevMonthBtn.addEventListener('click', function() {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar();
            });

            nextMonthBtn.addEventListener('click', function() {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar();
            });

            // Render calendar
            function renderCalendar() {
                const year = currentDate.getFullYear();
                const month = currentDate.getMonth();

                monthYear.textContent =
                    `${new Intl.DateTimeFormat('en-US', { month: 'long' }).format(currentDate)} ${year}`;

                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const daysInPrevMonth = new Date(year, month, 0).getDate();

                calendarDays.innerHTML = '';

                // Previous month days
                for (let i = 0; i < firstDay; i++) {
                    const day = document.createElement('div');
                    day.textContent = daysInPrevMonth - firstDay + i + 1;
                    day.classList.add('other-month');
                    calendarDays.appendChild(day);
                }

                // Current month days
                for (let i = 1; i <= daysInMonth; i++) {
                    const day = document.createElement('div');
                    day.textContent = i;
                    day.classList.add('current-month');

                    // Highlight selected date
                    if (selectedDate &&
                        selectedDate.getDate() === i &&
                        selectedDate.getMonth() === month &&
                        selectedDate.getFullYear() === year) {
                        day.classList.add('selected');
                    }

                    day.addEventListener('click', function() {
                        selectedDate = new Date(year, month, i);
                        dobInput.value = formatDate(selectedDate);
                        calendarDropdown.style.display = 'none';
                        renderCalendar();
                    });

                    calendarDays.appendChild(day);
                }

                // Next month days
                const totalCells = firstDay + daysInMonth;
                const remainingCells = totalCells > 35 ? 42 - totalCells : 35 - totalCells;

                for (let i = 1; i <= remainingCells; i++) {
                    const day = document.createElement('div');
                    day.textContent = i;
                    day.classList.add('other-month');
                    calendarDays.appendChild(day);
                }
            }

            function formatDate(date) {
                if (!date) return '';
                return new Intl.DateTimeFormat('en-US', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit'
                }).format(date);
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            // Show/Hide password
            $(".toggle-password").on("click", function() {
                var input = $("#password");
                if (input.attr("type") === "password") {
                    input.attr("type", "text");
                } else {
                    input.attr("type", "password");
                }
            });

            $("#password").on("keyup", function() {
                var password = $(this).val();
                var strength = 0;

                // Proper checks
                if (password.length >= 8) strength++; // Length must be >=8
                if (/[a-z]/.test(password)) strength++; // Has lowercase
                if (/[A-Z]/.test(password)) strength++; // Has uppercase
                if (/[0-9]/.test(password)) strength++; // Has number
                if (/[!@#$%^&*]/.test(password)) strength++; // Has special char

                // Reset bars
                $(".strength-bars div").removeClass("red orange green");

                if (password.length == 0) {
                    return;
                }

                // Coloring bars
                if (strength <= 2) {
                    $("#bar1").addClass("red");
                } else if (strength == 3 || strength == 4) {
                    $("#bar1, #bar2, #bar3").addClass("orange");
                } else if (strength >= 5) {
                    $("#bar1, #bar2, #bar3, #bar4").addClass("green");
                }
            });
        });
    </script>
@endsection
