@extends('layout.web.master')

@section('content')
    <!------------------------------------------ Register Section Start ------------------------------------------->

    <section class="register-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 centerCol">
                    <h2 class="regis-head">Student Register Form</h2>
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
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="register-main">
                                <div class="registration-form">
                                    <form action="{{ route('user.register') }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label>Email</label>
                                                <input type="email" name="email" placeholder="*email"
                                                    value="{{ old('email') }}">
                                                @error('email')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror

                                            </div>

                                            <div class="col-lg-6">
                                                <label>Student Phone Number</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" style="gap: 6px; align-items: center;">
                                                        <img src="https://flagcdn.com/20x15/us.png"
                                                            srcset="https://flagcdn.com/40x30/us.png 2x,
                                                            https://flagcdn.com/60x45/us.png 3x"
                                                            width="20" height="15" alt="United States"
                                                            style="vertical-align: middle;">
                                                        +1
                                                    </span>
                                                    <input type="text" name="cell_phone" class="form-control us-phone"
                                                        placeholder="student phone" maxlength="12"
                                                        value="{{ old('cell_phone') }}">
                                                </div>
                                                @error('cell_phone')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-6">
                                                <label>First Name</label>
                                                <input type="text" name="f_name" placeholder="*First name"
                                                    value="{{ old('f_name') }}">
                                                @error('f_name')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror

                                            </div>

                                            <div class="col-lg-6">
                                                <label>Last Name</label>
                                                <input type="text" name="l_name" placeholder="*last name"
                                                    value="{{ old('l_name') }}">
                                                @error('l_name')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror

                                            </div>

                                            <div class="col-lg-12">
                                                <div class="upload-regist">
                                                    <label class="upload-p">Student Image</label>
                                                    <div class="upload-container">
                                                        <div class="image-preview" id="imagePreview">
                                                        </div>
                                                        <div class="buttons">
                                                            <label for="fileInput" class="upload-btn">Upload</label>
                                                            <button class="remove-btn" id="removeBtn"
                                                                onclick="removeImage()">Remove</button>
                                                            <input type="file" name="image" id="fileInput"
                                                                accept="image/*" onchange="previewImage(event)">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="subscribe-textarea">
                                                    <label>Residential Address</label>
                                                    <textarea name="address">{{ old('address') }}</textarea>
                                                    @error('address')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror

                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="dob-container">
                                                    <label for="dob-input">Date Of Birth</label>
                                                    <input type="date" name="dob" id="dob"
                                                        value="{{ old('dob') }}" max="">
                                                    @error('dob')
                                                        <span class="text-danger small">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>


                                            <div class="col-lg-6">
                                                <label>City</label>
                                                <input type="text" name="city" placeholder="city"
                                                    value="{{ old('city') }}">
                                                @error('city')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror

                                            </div>

                                            <div class="col-lg-6">
                                                <label>Zip Code</label>
                                                <input type="number" name="zip_code" placeholder="zip code"
                                                    value="{{ old('zip_code') }}">
                                                @error('zip_code')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror

                                            </div>

                                            <div class="col-lg-6">
                                                <label>Parents Phone Number</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" style="gap: 6px; align-items: center;">
                                                        <img src="https://flagcdn.com/20x15/us.png"
                                                            srcset="https://flagcdn.com/40x30/us.png 2x,
                                                            https://flagcdn.com/60x45/us.png 3x"
                                                            width="20" height="15" alt="United States"
                                                            style="vertical-align: middle;">
                                                        +1
                                                    </span>
                                                    <input type="text" name="res_phone" class="form-control us-phone"
                                                        placeholder="Parents Phone" maxlength="12"
                                                        value="{{ old('res_phone') }}">
                                                </div>
                                                @error('res_phone')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>


                                            <div class="col-lg-6">
                                                <label>Guardian Name</label>
                                                <input type="text" name="guardian_name" placeholder="Guardian Name"
                                                    value="{{ old('guardian_name') }}">
                                                @error('guardian_name')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>


                                            <div class="col-lg-6">
                                                <label>High School</label>
                                                <input type="text" name="school" placeholder="High school"
                                                    value="{{ old('school') }}">
                                                @error('school')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>


                                            <div class="col-lg-6">
                                                <label for="news_source">How Did You Hear About Us</label>
                                                <select name="news_source" id="news_source" class="form-control">
                                                    <option value="" disabled
                                                        {{ old('news_source') ? '' : 'selected' }}>Select an option
                                                    </option>
                                                    <option value="google"
                                                        {{ old('news_source') == 'google' ? 'selected' : '' }}>Google
                                                    </option>
                                                    <option value="facebook"
                                                        {{ old('news_source') == 'facebook' ? 'selected' : '' }}>Facebook
                                                    </option>
                                                    <option value="instagram"
                                                        {{ old('news_source') == 'instagram' ? 'selected' : '' }}>Instagram
                                                    </option>
                                                    <option value="friend"
                                                        {{ old('news_source') == 'friend' ? 'selected' : '' }}>
                                                        Friend/Referral</option>
                                                    <option value="newspaper"
                                                        {{ old('news_source') == 'newspaper' ? 'selected' : '' }}>Newspaper
                                                    </option>
                                                    <option value="tv"
                                                        {{ old('news_source') == 'tv' ? 'selected' : '' }}>TV Advertisement
                                                    </option>
                                                    <option value="other"
                                                        {{ old('news_source') == 'other' ? 'selected' : '' }}>Other
                                                    </option>
                                                </select>
                                                @error('news_source')
                                                    <span class="text-danger small">{{ $message }}</span>
                                                @enderror
                                            </div>


                                            <div class="row mt-4">
                                                <div class="col-lg-6">
                                                    <div class="password-main">
                                                        <div class="password-wrapper">
                                                            <input type="password" name="password" id="password"
                                                                placeholder="*Password">
                                                            <span class="toggle-password">👁️</span>
                                                        </div>
                                                        <div class="strength-bars">
                                                            <div id="bar1"></div>
                                                            <div id="bar2"></div>
                                                            <div id="bar3"></div>
                                                            <div id="bar4"></div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="password-main">
                                                        <div class="password-wrapper">
                                                            <input type="password" name="password_confirmation"
                                                                id="password" placeholder="*confirm password">
                                                            <span class="toggle-password">👁️</span>
                                                        </div>
                                                        <div class="strength-bars">
                                                            <div id="bar1"></div>
                                                            <div id="bar2"></div>
                                                            <div id="bar3"></div>
                                                            <div id="bar4"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="register-last-btn">
                                                    <button>register</button>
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

    <!------------------------------------------ Register Section End --------------------------------------------->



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

    <!------------------------------------------ Schedule Section End --------------------------------------------->

    {{-- Script Is To Restrict User Minimum 18 years old --}}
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
            const phoneInputs = document.querySelectorAll('.us-phone');

            phoneInputs.forEach(function(input) {
                input.addEventListener('input', function() {
                    let value = this.value.replace(/\D/g, ''); // remove non-digits

                    if (value.length > 3 && value.length <= 6) {
                        value = value.slice(0, 3) + '-' + value.slice(3);
                    } else if (value.length > 6) {
                        value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6,
                            10);
                    }

                    this.value = value;
                });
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
