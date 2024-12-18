<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
     <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
          <div class="sidebar-brand-icon">
               @php
                    $perusahaan = \App\Models\Perusahaan::first();
               @endphp
               @if($perusahaan && $perusahaan->logo)
                    <img src="{{ asset('storage/' . $perusahaan->logo) }}" style="width:40px; height:40px; object-fit:cover; border-radius:50%;" alt="Logo Perusahaan">
               @else
                    <i class="bi bi-person-arms-up"></i>
               @endif
          </div>
          <div class="sidebar-brand-text mx-3">HRIS <sup>T3</sup></div>
     </a>

     <hr class="sidebar-divider my-0">
     <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
          <a class="nav-link" href="/dashboard">
               <i class="bi bi-speedometer2"></i>
               <span>Dashboard</span>
          </a>
     </li>
     <hr class="sidebar-divider">
     <div class="sidebar-heading">HRIS</div>

     @if (auth()->user()->role === 'HRD')
          <li class="nav-item {{ request()->is('activity') ? 'active' : '' }}">
               <a class="nav-link" href="/activity">
                    <i class="bi bi-tags-fill"></i>
                    <span>Activity</span>
               </a>
          </li>
          <li class="nav-item {{ request()->is('evaluasi-kinerja') ? 'active' : '' }}">
               <a class="nav-link" href="/evaluasi-kinerja">
                    <i class="bi bi-tags-fill"></i>
                    <span>Evaluasi Kinerja</span>
               </a>
          </li>
          <hr class="sidebar-divider mb-0">

          <li class="nav-item {{ request()->is('kontrak-kerja') ? 'active' : '' }}">
               <a class="nav-link" href="/kontrak-kerja">
                    <i class="bi bi-receipt"></i>
                    <span>Kontrak Kerja</span>
               </a>
          </li>
          <hr class="sidebar-divider mb-0">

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
          <hr class="sidebar-divider mb-0">

          <li class="nav-item {{ request()->is('pelamar') || request()->is('calon-karyawan') || request()->is('karyawan') ? 'active' : '' }}">
               <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseHuman"
                    aria-expanded="true" aria-controls="collapseHuman">
                    <i class="bi fa-fw bi-people-fill"></i>
                    <span>Human</span>
               </a>
               <div id="collapseHuman" class="collapse {{ request()->is('pelamar') || request()->is('calon-karyawan') || request()->is('karyawan') ? 'show' : '' }}" aria-labelledby="headingHuman" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                         <h6 class="collapse-header">Human :</h6>
                         <a class="collapse-item {{ request()->is('pelamar') ? 'active' : '' }}" href="/pelamar">Pelamar</a>
                         <a class="collapse-item {{ request()->is('calon-karyawan') ? 'active' : '' }}" href="/calon-karyawan">Calon Karyawan</a>
                         <a class="collapse-item {{ request()->is('karyawan') ? 'active' : '' }}" href="/karyawan">Karyawan</a>
                    </div>
               </div>
          </li>
          <hr class="sidebar-divider mb-0">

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

     @elseif (auth()->user()->role === 'Manager Divisi')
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
          <hr class="sidebar-divider mb-0">
          <li class="nav-item {{ request()->is('activity') ? 'active' : '' }}">
               <a class="nav-link" href="/activity">
                    <i class="bi bi-tags-fill"></i>
                    <span>Activity</span>
               </a>
          </li>
          <li class="nav-item {{ request()->is('evaluasi-kinerja') ? 'active' : '' }}">
               <a class="nav-link" href="/evaluasi-kinerja">
                    <i class="bi bi-tags-fill"></i>
                    <span>Evaluasi Kinerja</span>
               </a>
          </li>
          <hr class="sidebar-divider mb-0">
          <li class="nav-item {{ request()->is('kontrak-kerja') ? 'active' : '' }}">
               <a class="nav-link" href="/kontrak-kerja">
                    <i class="bi bi-receipt"></i>
                    <span>Kontrak Kerja</span>
               </a>
          </li>

     @elseif (auth()->user()->role === 'Karyawan')
          <li class="nav-item {{ request()->is('activity') ? 'active' : '' }}">
               <a class="nav-link" href="/activity">
                    <i class="bi bi-tags-fill"></i>
                    <span>Activity</span>
               </a>
          </li>
          <li class="nav-item {{ request()->is('evaluasi-kinerja') ? 'active' : '' }}">
               <a class="nav-link" href="/evaluasi-kinerja">
                    <i class="bi bi-tags-fill"></i>
                    <span>Evaluasi Kinerja</span>
               </a>
          </li>
          <hr class="sidebar-divider mb-0">
          <li class="nav-item {{ request()->is('kontrak-kerja') ? 'active' : '' }}">
               <a class="nav-link" href="/kontrak-kerja">
                    <i class="bi bi-receipt"></i>
                    <span>Kontrak Kerja</span>
               </a>
          </li>
          <hr class="sidebar-divider mb-0">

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
     @elseif (auth()->user()->role === 'Pelamar')
          <li class="nav-item {{ request()->routeIs('job') ? 'active' : '' }}">
               <a class="nav-link" href="/job">
                    <i class="bi bi-receipt"></i>
                    <span>Job</span>
               </a>
          </li>
          <li class="nav-item {{ request()->routeIs('lamaran') ? 'active' : '' }}">
               <a class="nav-link" href="/lamaran">
                    <i class="bi bi-receipt"></i>
                    <span>Lamaran</span>
               </a>
          </li>
     @endif

     <hr class="sidebar-divider mb-0">
</ul>