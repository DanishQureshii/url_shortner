<style>
  .sidebar-light-info .nav-sidebar>.nav-item>.nav-link.active {
    color: #fff !important;
    background: -webkit-linear-gradient(-12deg, #03d8c9, #1dc4d8, #31afdd, #5784e7 100%);
    box-shadow: none;
    /* border-radius: 25px; */
    border-top-right-radius: 35px;
    border-bottom-right-radius: 35px;
    font-weight: bold;
    width: 98%;
    /* margin: auto; */
    background: #fff;
  }

  .main-sidebar {
    background-position: center center;
    background-repeat: no-repeat;
    background-size: cover;
    height: 100vh !important;
    background: #000 !important;
    border-right: 1px solid #272727
  }

  .sidebar-light-info .nav-sidebar>.nav-item>.nav-link:hover {
    background-color: #454545;
    color: #fff !important;
  }

  .sidebar-light-info .nav-sidebar>.nav-item>.nav-link.active {
    border-top-right-radius: 0px;
    border-bottom-right-radius: 0px;
    width: 100%;
    font-weight: normal;
  }

  .content-wrapper {
    background: #000 !important;
  }

  .table tr th,
  .table tr td {
    border: 0.3px solid #555555 !important;
  }
</style>
<aside class="main-sidebar elevation-4 sidebar-light-info">
  <div class="side">
    <!-- Brand Logo -->
    <a href="{{ url('/user-panel/dashboard') }}" class="brand-link navbar-info" style="background: #000 !important;">

      <center>
        <p class="text-white">Admin Panel</p>
      </center>
    </a>
    <div class="user_name_img">

    </div>
    <!-- Sidebar -->
    <div class="sidebar">

      <!-- Sidebar Menu -->
      <nav class="mt-3">
        <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu"
          data-accordion="false">

          <!-- dashboard -->
          <li class="nav-item singlemenu">

            <a href="{{ url('/admin-panel/dashboard') }}" class="nav-link active">

              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p> Dashboard</p>
            </a>
          </li>


          <li class="nav-item">

            <a href="{{ url('/admin-panel/logout') }}" class="nav-link active">

              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p> Signout</p>
            </a>
          </li>
          <!-- logout -->

        </ul>
      </nav>
    </div>
  </div>
</aside>