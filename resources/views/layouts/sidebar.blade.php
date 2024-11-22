<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

     <!-- Sidebar - Brand -->
     <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
          <div class="sidebar-brand-icon rotate-n-15">
               <i class="bi bi-person-arms-up"></i>
          </div>
          <div class="sidebar-brand-text mx-3">HRIS <sup>T3</sup></div>
     </a>

     <!-- Divider -->
     <hr class="sidebar-divider my-0">

     <!-- Nav Item - Dashboard -->
     <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
          <a class="nav-link" href="/dashboard">
               <i class="fas fa-fw fa-tachometer-alt"></i>
               <span>Dashboard</span>
          </a>
     </li>

     <!-- Divider -->
     <hr class="sidebar-divider">

     <!-- Heading -->
     <div class="sidebar-heading">Customers</div>

     <li class="nav-item {{ request()->is('customers') || request()->is('guest-book') ? 'active' : '' }}">
          <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseOne"
               aria-expanded="true" aria-controls="collapseOne">
               <i class="bi fa-fw bi-people-fill"></i>
               <span>Guests</span>
          </a>
          <div id="collapseOne" class="collapse {{ request()->is('customers') || request()->is('guest-book') ? 'show' : '' }}" aria-labelledby="headingOne" data-parent="#accordionSidebar">
               <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Guest :</h6>
                    <a class="collapse-item {{ request()->is('customers') ? 'active' : '' }}" href="/customers">Customers</a>
                    <a class="collapse-item {{ request()->is('guest-book') ? 'active' : '' }}" href="/guest-book">GuestBooks</a>
               </div>
          </div>
     </li>

     <li class="nav-item {{ request()->is('job') ? 'active' : '' }}">
          <a class="nav-link" href="/job">
               <i class="bi bi-tags-fill"></i>
               <span>Job</span>
          </a>
     </li>

     <li class="nav-item {{ request()->is('spk') ? 'active' : '' }}">
          <a class="nav-link" href="/spk">
               <i class="bi bi-building-fill-gear"></i>
               <span>SPK</span>
          </a>
     </li>

     <hr class="sidebar-divider">

     <div class="sidebar-heading">Kasir</div>

     <li class="nav-item {{ request()->is('pembayaran') ? 'active' : '' }}">
          <a class="nav-link" href="/pembayaran">
               <i class="bi bi-pc-display-horizontal"></i>
               <span>Pembayaran</span>
          </a>
     </li>

     <hr class="sidebar-divider">

     <div class="sidebar-heading">Master</div>

     <!-- Nav Item - Pages Collapse Menu -->
     <li class="nav-item {{ request()->is('sparepart') || request()->is('jasa-rekondisi') ? 'active' : '' }}">
          <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
               aria-expanded="true" aria-controls="collapseTwo">
               <i class="fas fa-fw fa-cog"></i>
               <span>Components</span>
          </a>
          <div id="collapseTwo" class="collapse {{ request()->is('sparepart') || request()->is('jasa-rekondisi') ? 'show' : '' }}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
               <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Atur Komponen :</h6>
                    <a class="collapse-item {{ request()->is('sparepart') ? 'active' : '' }}" href="/sparepart">Sparepart</a>
                    <a class="collapse-item {{ request()->is('jasa-rekondisi') ? 'active' : '' }}" href="/jasa-rekondisi">Jasa Rekondisi</a>
               </div>
          </div>
     </li>

     <li class="nav-item {{ request()->is('karyawan') ? 'active' : '' }}">
          <a class="nav-link" href="/karyawan">
               <i class="bi bi-person-fill-gear"></i>
               <span>Karyawan</span>
          </a>
     </li>

     {{-- <hr class="sidebar-divider my-0">

     <li class="nav-item {{ request()->is('laporan') ? 'active' : '' }}">
          <a class="nav-link" href="/laporan">
               <i class="bi bi-book-fill"></i>
               <span>Laporan</span>
          </a>
     </li> --}}

     <!-- Nav Item - Utilities Collapse Menu -->
     {{-- <li class="nav-item">
          <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
               aria-expanded="true" aria-controls="collapseUtilities">
               <i class="fas fa-fw fa-wrench"></i>
               <span>Utilities</span>
          </a>
          <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
               data-parent="#accordionSidebar">
               <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Custom Utilities:</h6>
                    <a class="collapse-item" href="utilities-color.html">Colors</a>
                    <a class="collapse-item" href="utilities-border.html">Borders</a>
                    <a class="collapse-item" href="utilities-animation.html">Animations</a>
                    <a class="collapse-item" href="utilities-other.html">Other</a>
               </div>
          </div>
     </li>

     <!-- Divider -->
     <hr class="sidebar-divider">

     <!-- Heading -->
     <div class="sidebar-heading">
         Addons
     </div>

     <!-- Nav Item - Pages Collapse Menu -->
     <li class="nav-item">
          <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
               aria-expanded="true" aria-controls="collapsePages">
               <i class="fas fa-fw fa-folder"></i>
               <span>Pages</span>
          </a>
          <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
               <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Login Screens:</h6>
                    <a class="collapse-item" href="login.html">Login</a>
                    <a class="collapse-item" href="register.html">Register</a>
                    <a class="collapse-item" href="forgot-password.html">Forgot Password</a>
                    <div class="collapse-divider"></div>
                    <h6 class="collapse-header">Other Pages:</h6>
                    <a class="collapse-item" href="404.html">404 Page</a>
                    <a class="collapse-item" href="blank.html">Blank Page</a>
               </div>
          </div>
     </li>

     <!-- Nav Item - Charts -->
     <li class="nav-item">
          <a class="nav-link" href="charts.html">
               <i class="fas fa-fw fa-chart-area"></i>
               <span>Charts</span>
          </a>
     </li>

     <!-- Nav Item - Tables -->
     <li class="nav-item">
          <a class="nav-link" href="tables.html">
               <i class="fas fa-fw fa-table"></i>
               <span>Tables</span>
          </a>
     </li> --}}

     <!-- Divider -->
     <hr class="sidebar-divider d-none d-md-block">

     {{-- <!-- Sidebar Toggler (Sidebar) -->
     <div class="text-center d-none d-md-inline">
          <button class="rounded-circle border-0" id="sidebarToggle"></button>
     </div> --}}

</ul>