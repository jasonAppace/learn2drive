<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <link rel="icon" href="{{asset('instructor-assets/images/LogoIcon.png')}}" type="image/png" />
  
  <!-- CSS plugins -->
  <link href="{{asset('instructor-assets/plugins/vectormap/jquery-jvectormap-2.0.2.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/plugins/simplebar/css/simplebar.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/plugins/metismenu/css/metisMenu.min.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/plugins/datatable/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/plugins/select2/css/select2-bootstrap4.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/plugins/highcharts/css/dark-unica.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/plugins/yearpicker/css/yearpicker.css')}}" rel="stylesheet">

  <!-- External CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <!-- Bootstrap CSS -->
  <link href="{{asset('instructor-assets/css/bootstrap.min.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/css/bootstrap-extended.css')}}" rel="stylesheet" />
  
  <!-- App CSS -->
  <link href="{{asset('instructor-assets/css/style.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/css/custom.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/css/icons.css')}}" rel="stylesheet">
  
  <!-- Loader CSS -->
  <link href="{{asset('instructor-assets/css/pace.min.css')}}" rel="stylesheet" />

  <!-- Theme Styles -->
  <link href="{{asset('instructor-assets/css/dark-theme.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/css/light-theme.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/css/semi-dark.css')}}" rel="stylesheet" />
  <link href="{{asset('instructor-assets/css/header-colors.css')}}" rel="stylesheet" />

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <title>Learn 2 Drive</title>
</head>

<body>


  <!--start wrapper-->
    <div class="wrapper">
        @include('layout.instructor._partials._header')
        @include('layout.instructor._partials._sidebar')

        <main class="page-content">
            @yield('content')
        </main>

        <div class="overlay nav-toggle-icon"></div>

        @include('layout.instructor._partials._footer')

        <a href="javascript:;" class="back-to-top">
            <i class='bx bxs-up-arrow-alt'></i>
        </a>
    </div>
    <!--end wrapper-->





    
  <!-- Bootstrap bundle JS -->
  <script src="{{asset('instructor-assets/js/bootstrap.bundle.min.js')}}"></script>
  
  <!-- JS plugins -->
  
  
  <script src="{{asset('instructor-assets/plugins/simplebar/js/simplebar.min.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/metismenu/js/metisMenu.min.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/chartjs/js/Chart.min.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/chartjs/js/Chart.extension.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/apexcharts-bundle/js/apexcharts.min.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/datatable/js/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/datatable/js/dataTables.bootstrap5.min.js')}}"></script>
  <script src="{{asset('instructor-assets/js/table-datatable.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/select2/js/select2.min.js')}}"></script>
  <script src="{{asset('instructor-assets/js/form-select2.js')}}"></script>
  
  <!-- Highcharts JS -->
  <script src="{{asset('instructor-assets/plugins/highcharts/js/highcharts.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/highcharts/js/highcharts-more.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/highcharts/js/variable-pie.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/highcharts/js/solid-gauge.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/highcharts/js/highcharts-3d.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/highcharts/js/cylinder.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/highcharts/js/funnel3d.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/highcharts/js/exporting.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/highcharts/js/export-data.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/highcharts/js/accessibility.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/highcharts/js/highcharts-custom.script.js')}}"></script>
  
 
  <!-- App JS -->
  <script src="{{asset('instructor-assets/js/app.js')}}"></script>
  <script src="{{asset('instructor-assets/js/pace.min.js')}}"></script>
  <script src="{{asset('instructor-assets/js/index.js')}}"></script>
  <script src="{{asset('instructor-assets/plugins/yearpicker/js/yearpicker.js')}}"></script>

  <script>
    new PerfectScrollbar(".best-product");
    
    $(document).ready(function() {
      // Yearpicker initialization
      $('.yearpicker').yearpicker({
        autoHide: true, 
        year: 2025, 
        startYear: 2000, 
        endYear: 2030, 
        onChange: function(value) {
          console.log('Selected year:', value);
        }
      });
      
      // Dropdown menu handling
      $(".menuBtn").click(function(e) {
        e.stopPropagation();
        let dropdownMenu = $(this).siblings(".dropdown-menu");
        $(".dropdown-menu").not(dropdownMenu).hide();
        dropdownMenu.toggle();
      });
      
      $(document).click(function(e) {
        if (!$(e.target).closest(".menuBtn, .dropdown-menu").length) {
          $(".dropdown-menu").hide();
        }
      });
      
      $(".dropdown-menu .dropdown-item").click(function() {
        $(this).closest(".dropdown-menu").hide();
      });
    });
    
    // Google Maps functionality
    var map;
    var drivers = [
      {
        id: 1,
        marker: null,
        route: [
          [37.7749, -122.4194],
          [37.7849, -122.4294],
          [37.7949, -122.4394]
        ],
        index: 0
      },
      {
        id: 2,
        marker: null,
        route: [
          [40.7128, -74.0060],
          [40.7228, -74.0160],
          [40.7328, -74.0260]
        ],
        index: 0
      }
    ];

    function initMap() {
      map = new google.maps.Map(document.getElementById('map'), {
        center: { lat: 37.7749, lng: -122.4194 },
        zoom: 12
      });

      // Initialize driver markers
      drivers.forEach(driver => {
        driver.marker = new google.maps.Marker({
          position: { lat: driver.route[0][0], lng: driver.route[0][1] },
          map: map,
          title: "Driver " + driver.id,
          icon: "https://maps.google.com/mapfiles/ms/icons/car.png"
        });
      });

      // Start moving the drivers
      setInterval(moveDrivers, 2000);
    }

    function moveDrivers() {
      drivers.forEach(driver => {
        if (driver.index < driver.route.length - 1) {
          driver.index++;
        } else {
          driver.index = 0; // Reset route loop
        }

        var newPosition = {
          lat: driver.route[driver.index][0],
          lng: driver.route[driver.index][1]
        };

        // Smooth transition animation
        driver.marker.setPosition(newPosition);
        map.panTo(newPosition);
      });
    }

    // Initialize map when document is ready
    if (typeof google !== 'undefined') {
      initMap();
    }
  </script>
</body>
</html>