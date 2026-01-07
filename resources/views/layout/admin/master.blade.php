<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Learn2Drive</title>

    <link href="{{ asset('admin-assets/images/LogoIcon.png') }}" type="image/png" rel="icon" />

    {{-- Plugins --}}
    <link href="{{ asset('admin-assets/plugins/vectormap/jquery-jvectormap-2.0.2.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/plugins/select2/css/select2-bootstrap4.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/plugins/highcharts/css/dark-unica.css') }}" rel="stylesheet" />

    {{-- External --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    {{-- Core CSS --}}
    <link href="{{ asset('admin-assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/css/bootstrap-extended.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/css/icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/css/pace.min.css') }}" rel="stylesheet" />

    {{-- Themes --}}
    <link href="{{ asset('admin-assets/css/dark-theme.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/css/light-theme.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/css/semi-dark.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin-assets/css/header-colors.css') }}" rel="stylesheet" />

     <script src="{{ asset('admin-assets/js/jquery.min.js') }}"></script>
     
    {{-- Sweet Alert Link --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.18/dist/sweetalert2.min.css" rel="stylesheet">

    <script>
        const PUSHER_KEY = "{{ env('PUSHER_APP_KEY') }}";
        const PUSHER_CLUSTER = "{{ env('PUSHER_APP_CLUSTER') }}";
    </script>

    <style>
        .swal2-container-custom {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .swal2-popup-custom {
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid #e3e6f0;
        }

        .swal2-title-custom {
            color: #4e73df;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .swal2-html-container-custom {
            font-size: 1rem;
            line-height: 1.5;
        }

        @keyframes slideIn {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .swal2-show {
            animation: slideIn 0.3s ease-out;
        }
    </style>
</head>

<body>
    <!--start wrapper-->
    <div class="wrapper">
        @include('layout.admin._partials._header')
        @include('layout.admin._partials._sidebar')

        <main class="page-content">
            @yield('content')
        </main>

        <div class="overlay nav-toggle-icon"></div>

        @include('layout.admin._partials._footer')

        <a href="javascript:;" class="back-to-top">
            <i class='bx bxs-up-arrow-alt'></i>
        </a>
    </div>
    <!--end wrapper-->




    {{-- Scripts --}}
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    {{-- SWAL TOAST MESSAGE --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.18/dist/sweetalert2.min.js"></script>

    <script src="{{ asset('admin-assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/chartjs/js/Chart.min.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/chartjs/js/Chart.extension.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/apexcharts-bundle/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/table-datatable.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/form-select2.js') }}"></script>

    {{-- Highcharts --}}
    <script src="{{ asset('admin-assets/plugins/highcharts/js/highcharts.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/highcharts/js/highcharts-more.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/highcharts/js/variable-pie.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/highcharts/js/solid-gauge.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/highcharts/js/highcharts-3d.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/highcharts/js/cylinder.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/highcharts/js/funnel3d.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/highcharts/js/exporting.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/highcharts/js/export-data.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/highcharts/js/accessibility.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/highcharts/js/highcharts-custom.script.js') }}"></script>

    {{-- App --}}
    <script src="{{ asset('admin-assets/js/app.js') }}"></script>
    <script src="{{ asset('admin-assets/js/pace.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/index.js') }}"></script>

    {{-- Summernote --}}
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>


    {{-- Custom JS --}}
    <script>
        new PerfectScrollbar(".best-product")
    </script>

    <script>
        $(document).ready(function() {
            $(".mySummernote").summernote();
            $('.dropdown-toggle').dropdown();
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".file-input").change(function(event) {
                var file = event.target.files[0];

                if (file) {
                    var fileType = file.type;
                    if (fileType === "image/jpeg" || fileType === "image/jpg") {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            $("#imagePreview").attr("src", e.target.result).show();
                        }
                        reader.readAsDataURL(file);
                    } else {
                        alert("Only JPG or JPEG files are allowed!");
                        $(this).val(""); // Reset file input
                    }
                }
            });
            $('.dealAddBtn').on('click', function() {
                let clone = $('.DealToClone').last().clone();
                clone.find('.delete-btn').remove();
                clone.append('<button class="mt-3 btn btn-primary delete-btn">Delete</button>');
                $('#DealContainer').append(clone);
            });
            $('#DealContainer').on('click', '.delete-btn', function() {
                $(this).closest('.DealToClone').remove();
            });
        });
    </script>

   <script>
        $(document).ready(function() {
            Pusher.logToConsole = true;
            pusherInit();

            function pusherInit() {
                Pusher.logToConsole = true;
                var pusher = new Pusher(PUSHER_KEY, {
                    cluster: PUSHER_CLUSTER,
                    authEndpoint: "{{ route('pusherAuth') }}",
                    auth: {
                        params: function() {
                            return {
                                socket_id: pusher.connection.socket_id,
                                channel_name: 'private-learn2drive'
                            };
                        },
                        headers: {
                            'X-CSRF-Token': '{{ csrf_token() }}'
                        }
                    }
                });

                pusher.connection.bind('connected', function() {
                    var userChannel = 'private-learn2drive';
                    var channel = pusher.subscribe(userChannel);

                    //Channel To Send Notification For New Booking
                    channel.bind('booking', function(data) {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'info',
                            title: 'New Booking Submitted',
                            text: 'New Booking Submitted By User',
                            showConfirmButton: false,
                            timer: 5000,
                            toast: true,
                            customClass: {
                                popup: 'swal2-toast'
                            },
                            didClose: () => {
                                location
                                    .reload();
                            }
                        });
                    });

                    //Channel To Send Notification For User Register
                    channel.bind('user', function(data) {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'info',
                            title: 'New User Registered',
                            text: 'New Registered Successfully',
                            showConfirmButton: false,
                            timer: 5000,
                            toast: true,
                            customClass: {
                                popup: 'swal2-toast'
                            },
                            didClose: () => {
                                location
                                    .reload();
                            }
                        });
                    });

                     //Channel To Send Notification For Instructor Register
                    channel.bind('user', function(data) {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'info',
                            title: 'New Instructor Registered',
                            text: 'New Instructor Registered Successfully',
                            showConfirmButton: false,
                            timer: 5000,
                            toast: true,
                            customClass: {
                                popup: 'swal2-toast'
                            },
                            didClose: () => {
                                location
                                    .reload();
                            }
                        });
                    });


                    //Space to add another channel
                });
            }
        });
    </script>
</body>

</html>
