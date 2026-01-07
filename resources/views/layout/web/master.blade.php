<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow,noarchive" />

    <link rel="icon" href="{{ asset('web-assets/images/LogoIcon.png') }}" type="image/png" />

    <title>Learn2 Drive Academy</title>



    <!-- CDN CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/css/bootstrap.min.css"
        integrity="sha512-SbiR/eusphKoMVVXysTKG/7VseWii+Y3FdHrt0EpKgpToZeemhqHeZeLWLhJutz/2ut2Vw1uQEj2MbRF+TVBUA=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

   

    <!-- Local CSS Assets -->
    <link href="{{ asset('web-assets/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('web-assets/fontawesome5/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('web-assets/slick/slick.css') }}" rel="stylesheet">
    <link href="{{ asset('web-assets/slick/slick-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('web-assets/css/slicknav.css') }}" rel="stylesheet">
    <link href="{{ asset('web-assets/css/fancybox.css') }}" rel="stylesheet">
    <link href="{{ asset('web-assets/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('web-assets/css/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('web-assets/css/wp-custom.css') }}" rel="stylesheet">
    <link href="{{ asset('web-assets/css/responsive.css') }}" rel="stylesheet">


    <script src="{{ asset('web-assets/js/jquery-3.6.0.min.js') }}"></script>

    {{-- Sweet Alert Link --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.18/dist/sweetalert2.min.css" rel="stylesheet">


    <!-- Moment.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

</head>



<body>

    @include('layout.web._partials._header')

    @yield('content')

    @include('layout.web._partials._footer')




    <!-- GTranslate Widget -->
    <div class="gtranslate_wrapper"></div>

    {{-- Scripts --}}
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    {{-- SWAL TOAST MESSAGE --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.18/dist/sweetalert2.min.js"></script>

    <script src="https://cdn.gtranslate.net/widgets/latest/float.js" defer></script>

    <!-- Local JS Assets -->
    <script src="{{ asset('web-assets/js/wow.js') }}"></script>
    <script src="{{ asset('web-assets/slick/slick.js') }}"></script>
    <script src="{{ asset('web-assets/js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('web-assets/js/fancybox.js') }}"></script>
    <script src="{{ asset('web-assets/js/font-awesome.js') }}"></script>
    <script src="{{ asset('web-assets/js/bootstrap.js') }}"></script>
    <script src="{{ asset('web-assets/js/font.js') }}"></script>
    <script src="{{ asset('web-assets/js/custom.js') }}"></script>

    <script>
        window.gtranslateSettings = {
            "default_language": "en",
            "languages": ["en", "es"],
            "wrapper_selector": ".gtranslate_wrapper",
            "switcher_horizontal_position": "right",
            "alt_flags": {
                "en": "usa",
                "fr": "quebec"
            }
        }
    </script>



</body>

</html>
