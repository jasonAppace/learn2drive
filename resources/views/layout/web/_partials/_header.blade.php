 <!------------------------------------------ Header Section Start ------------------------------------------->

 <header>
     <div class="menuSec">
         <div class="ms-5 me-5">
             <div class="row align-items-center">
                 <div class="col-md-2 col-sm-6 col-6">
                     <a href="{{ route('web.index') }}"><img src="{{ asset('web-assets/images/logo.png') }}"
                             alt="img"></a>
                 </div>
                 <div class="col-md-8 d-none d-md-block">
                     <ul id="menu">
                         <li><a href="{{ route('web.index') }}" class="active">Home</a></li>
                         <li><a href="{{ route('web.about') }}">About Us</a></li>
                         <li><a href="{{ route('web.services') }}">Services</a></li>
                         <li><a href="{{ route('web.instructors') }}">Instructors</a></li>
                         <li><a href="{{ route('web.packages') }}">Packages</a></li>
                         <li><a href="{{ route('web.appointment') }}">Scheduled Appointment</a></li>

                         @auth('web')
                             {{-- Logged-in User --}}
                             {{-- <li><a href="{{ route('check.availability') }}">Check Availability</a></li> --}}
                             <li class="nav-item">
                                 <a class="nav-link" href="{{ route('user.bookings') }}">
                                     Dashboard
                                 </a>
                             </li>
                         @endauth

                         @auth('web')
                             <li>
                                 <form action="{{ route('user.logout') }}" method="POST" style="display: inline;">
                                     @csrf
                                     <button type="submit"
                                         style="background: none; border: none; color: #fff; cursor: pointer;">Logout</button>
                                 </form>
                             </li>
                         @endauth

                         @guest('web')
                             @guest('instructor')
                                 <li><a href="{{ route('user.login') }}">Login</a></li>
                             @endguest
                         @endguest
                     </ul>



                 </div>
                 <div class="col-md-2 col-sm-6 col-6 justify-content-end d-flex">
                     <a href="{{ route('web.contactus') }}" class="theme_btn">
                         <i class="fa-regular fa-circle-user"></i>
                         contact us</a>
                 </div>
             </div>
         </div>
     </div>
 </header>

 <!------------------------------------------ Header Section End --------------------------------------------->
