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
     <div class="sidebar-heading">Human Resource</div>

     <li class="nav-item {{ request()->is('job') || request()->is('lamaran') ? 'active' : '' }}">
          <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseOne"
               aria-expanded="true" aria-controls="collapseOne">
               <i class="bi fa-fw bi-folder-symlink"></i>
               <span>Recruitment</span>
          </a>
          <div id="collapseOne" class="collapse {{ request()->is('job') || request()->is('lamaran') ? 'show' : '' }}" aria-labelledby="headingOne" data-parent="#accordionSidebar">
               <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Recruitment :</h6>
                    <a class="collapse-item {{ request()->is('job') ? 'active' : '' }}" href="/job">Job</a>
                    <a class="collapse-item {{ request()->is('lamaran') ? 'active' : '' }}" href="/lamaran">Lamaran</a>
               </div>
          </div>
     </li>
     <li class="nav-item {{ request()->is('pelamar') || request()->is('karyawan') ? 'active' : '' }}">
          <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseHuman"
               aria-expanded="true" aria-controls="collapseHuman">
               <i class="bi fa-fw bi-people-fill"></i>
               <span>Human</span>
          </a>
          <div id="collapseHuman" class="collapse {{ request()->is('pelamar') || request()->is('karyawan') ? 'show' : '' }}" aria-labelledby="headingHuman" data-parent="#accordionSidebar">
               <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Human :</h6>
                    <a class="collapse-item {{ request()->is('pelamar') ? 'active' : '' }}" href="/pelamar">Pelamar</a>
                    <a class="collapse-item {{ request()->is('karyawan') ? 'active' : '' }}" href="/karyawan">Karyawan</a>
               </div>
          </div>
     </li>

     <li class="nav-item {{ request()->is('kontrak-kerja') ? 'active' : '' }}">
          <a class="nav-link" href="/kontrak-kerja">
               <i class="bi bi-tags-fill"></i>
               <span>Kontrak Kerja</span>
          </a>
     </li>

     <li class="nav-item {{ request()->is('activity') ? 'active' : '' }}">
          <a class="nav-link" href="/activity">
               <i class="bi bi-tags-fill"></i>
               <span>activity</span>
          </a>
     </li>
     
     <li class="nav-item {{ request()->is('evaluasi-kinerja') ? 'active' : '' }}">
          <a class="nav-link" href="/evaluasi-kinerja">
               <i class="bi bi-tags-fill"></i>
               <span>Evaluasi Kinerja</span>
          </a>
     </li>

     <hr class="sidebar-divider">

     <div class="sidebar-heading">Master</div>

     {{-- <li class="nav-item {{ request()->is('report') ? 'active' : '' }}">
          <a class="nav-link" href="/report">
               <i class="bi bi-person-fill-gear"></i>
               <span>Report</span>
          </a>
     </li> --}}
     <li class="nav-item {{ request()->is('setting/hak-akses') || request()->is('setting/perusahaan') ? 'active' : '' }}">
          <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSettings"
               aria-expanded="true" aria-controls="collapseSettings">
               <i class="bi fa-fw bi-gear-fill"></i>
               <span>Settings</span>
          </a>
          <div id="collapseSettings" class="collapse {{ request()->is('setting/hak-akses') || request()->is('setting/perusahaan') ? 'show' : '' }}" aria-labelledby="headingSettings" data-parent="#accordionSidebar">
               <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Settings :</h6>
                    <a class="collapse-item {{ request()->is('setting/hak-akses') ? 'active' : '' }}" href="/setting/hak-akses">Hak Akses</a>
                    <a class="collapse-item {{ request()->is('setting/perusahaan') ? 'active' : '' }}" href="/setting/perusahaan">Perusahaan</a>
               </div>
          </div>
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