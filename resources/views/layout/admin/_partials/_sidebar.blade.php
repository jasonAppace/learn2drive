<!--start sidebar -->
<aside class="sidebar-wrapper" data-simplebar="true" style="background: #fffbec;">
    <div class="sidebar-header" style="background: #fffbec;">
        {{-- <div>
        <img src="{{asset('admin-assets/images/logo-icon.png')}}" class="logo-icon" alt="logo icon">
      </div> --}}
        <div>
            <img src="{{ asset('admin-assets/images/logo.png') }}" class="logo-text" style="width: 140px;" alt="logo text">
            <!-- <h4 class="logo-text">Triplecos</h4> -->
        </div>
        <div class="toggle-icon ms-auto"><i class="bi bi-list"></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('admin.index') }}" class="">
                <div class="parent-icon"><img src="{{ asset('admin-assets/images/icons/(3).png') }}" class="logo-icon"
                        alt="logo icon" style="width: 18px;">
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
            <!-- <ul>
                  <li> <a href="javascript:;"><i class="bi bi-circle"></i>Blank</a>
                </li>
              </ul> -->
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('admin-assets/images/icons/(6).png') }}" class="logo-icon"
                        alt="logo icon" style="width: 18px;">
                </div>
                <div class="menu-title">Instructors Management</div>
            </a>
            <ul>
                <li> <a href="{{ route('all.instructor') }}"><i class="bi bi-circle"></i>All Instructors</a>
                </li>


            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('admin-assets/images/icons/(6).png') }}" class="logo-icon"
                        alt="logo icon" style="width: 18px;">
                </div>
                <div class="menu-title">Users Management</div>
            </a>
            <ul>
                <li> <a href="{{ route('all.users') }}"><i class="bi bi-circle"></i>All Users</a>
                </li>

            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('admin-assets/images/icons/(6).png') }}" class="logo-icon"
                        alt="logo icon" style="width: 18px;">
                </div>
                <div class="menu-title">Booking Management</div>
            </a>
            <ul>
                <li> <a href="{{ route('all.user.bookings') }}"><i class="bi bi-circle"></i>All User Bookings</a>
                </li>

            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('admin-assets/images/icons/(6).png') }}" class="logo-icon"
                        alt="logo icon" style="width: 18px;">
                </div>
                <div class="menu-title">Schedule Management</div>
            </a>
            <ul>
                <li> <a href="{{ route('all.instructor.schedules') }}"><i class="bi bi-circle"></i>All Instructor
                        Schedule</a>
                </li>

            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><img src="{{ asset('admin-assets/images/icons/(6).png') }}" class="logo-icon"
                        alt="logo icon" style="width: 18px;">
                </div>
                <div class="menu-title">Packages Management</div>
            </a>
            <ul>
                <li> <a href="{{ route('all.packages') }}"><i class="bi bi-circle"></i>All Packages</a>
                </li>

            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-grid-fill"></i>
                </div>
                <div class="menu-title">Zone Management</div>
            </a>
            <ul>
                <li> <a href="{{ route('zoneList') }}"><i class="bi bi-circle"></i>All Zones
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class="bi bi-grid-fill"></i></div>
                <div class="menu-title">Chats</div>
            </a>
            <ul>
                <li>
                    <a href="{{ route('chat.list') }}">
                        <i class="bi bi-circle"></i> All Chats
                    </a>
                </li>
            </ul>
        </li>




        <!-- <li class="menu-label">Others</li> -->
    </ul>
    <!--end navigation-->
</aside>
<!--end sidebar -->
