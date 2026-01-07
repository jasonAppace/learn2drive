<!--start sidebar -->
<aside class="sidebar-wrapper" data-simplebar="true" style="background: #000;">
  <div class="sidebar-header" style="background: #000;">
    <div>
      <img src="{{asset('instructor-assets/images/LogoIcon.png')}}" class="logo-icon" alt="logo icon">
    </div>
    <div>
      <img src="{{asset('instructor-assets/images/LogoText.png')}}" class="logo-text" style="width: 140px;" alt="logo text">
      <!-- <h4 class="logo-text">Triplecos</h4> -->
    </div>
    <div class="toggle-icon ms-auto"><i class="bi bi-list"></i>
    </div>
  </div>
  <!--navigation-->
  <ul class="metismenu" id="menu">
    <li>
      <a href="{{route('instructor.index')}}" class="">
        <div class="parent-icon">
          <i class="fa-solid fa-gauge"></i>
        </div>
        <div class="menu-title">Dashboard</div>
      </a>
     
    </li>
    <li>
      <a href="javascript:;" class="">
      <div class="parent-icon">
        <i class="fa-solid fa-box"></i>
      </div>
      <div class="menu-title">Booking Management</div>
      </a>
      <ul>
        <li>
          <a href="{{route('all.bookings')}}"><i class="bi bi-circle"></i>All Bookings</a>
        </li>
        <li>
          <a href="{{route('pending.bookings')}}"><i class="bi bi-circle"></i>Pending Bookings</a>
        </li>
        <li>
          <a href="{{route('cancel.bookings')}}"><i class="bi bi-circle"></i>Canceled Bookings</a>
        </li>
        <li>
          <a href="{{route('completed.bookings')}}"><i class="bi bi-circle"></i>Completed Bookings</a>
        </li>
      </ul>
    </li>

     <li>
      <a href="{{route('all.availability')}}" class="">
      <div class="parent-icon">
        <i class="fa-solid fa-box"></i>
      </div>
      <div class="menu-title">Availability Management</div>
      </a>
      <ul>
       
      </ul>
    </li>
   
  </ul>
  <!--end navigation-->
</aside>
<!--end sidebar -->