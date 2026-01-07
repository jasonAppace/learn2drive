<header class="top-header">
    <nav class="navbar navbar-expand gap-3" style="background: #983909;">
      <div class="mobile-toggle-icon fs-3 d-flex d-lg-none">
        <i class="bi bi-list"></i>
      </div>
     
      <div class="top-navbar-right ms-auto">
        <ul class="navbar-nav align-items-center gap-1">
          <li class="nav-item search-toggle-icon d-flex d-lg-none">
            <a class="nav-link" href="javascript:;">
              <div class="">
                <i class="fa-solid fa-magnifying-glass"></i>
              </div>
            </a>
          </li>
        
        </ul>
      </div>
      <div class="dropdown dropdown-user-setting">
        <a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
          <div class="user-setting d-flex align-items-center gap-3" style="background: #983909;">
            <img src="{{ auth()->user()->image ?? asset('assets/images/user_default.jpg')  }}" class="user-img" alt="">
            <div class="d-none d-sm-block">
              <p class="user-name mb-0">{{ auth()->user()->name  }}</p>

              <small class="mb-0 dropdown-user-designation">Admin</small>
            </div>
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item" href="{{route('edit.admin.profile')}}">
              <div class="d-flex align-items-center">
                <div class=""><i class="bi bi-person-fill"></i></div>
                <div class="ms-3"><span>Profile</span></div>
              </div>
            </a>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>
          <li>
            <a class="dropdown-item" href="LoginPage.php">
              <div class="d-flex align-items-center">
                <div class=""><i class="bi bi-lock-fill"></i></div>
                <form action="{{route('admin.logout')}}" method="POST" >
                  @csrf
                  <button type="submit" class="ms-3"><span>Logout</span></button>
              </form>
              </div>
            </a>
          </li>
        </ul>
      </div>
    </nav>
  </header>