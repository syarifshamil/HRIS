<aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
     <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
          <i class="fe fe-x"><span class="sr-only"></span></i>
     </a>
     <nav class="vertnav navbar navbar-light">
          <div class="w-100 mb-4 d-flex">
               <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="./index.html">
                    <img src="{{ asset('img/logo_cgs.jpg') }}" id="logo" class="navbar-brand-img brand-sm" alt="">
               </a>
          </div>
          <ul class="navbar-nav flex-fill w-100 mb-2">
               <li class="nav-item w-100 {{ request()->is('dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="/dashboard">
                         <i class="fe fe-globe fe-16"></i>
                         <span class="ml-3 item-home">Dashboard</span>
                    </a>
               </li>
          </ul>

          @if (auth()->user()->role === "HRD")
               <p class="text-muted nav-heading mt-3 mb-1"><span>Recruitments</span></p>
               <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown {{ request()->is('job') || request()->is('lamaran') ? 'active' : '' }}">
                         <a href="#recruitments" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                              <i class="fe fe-award fe-16"></i>
                              <span class="ml-3 item-text">Recruitments</span><span class="sr-only">(current)</span>
                         </a>
                         <ul class="collapse list-unstyled pl-4 w-100" id="recruitments">
                              <li class="nav-item">
                                   <a class="nav-link pl-3  {{ request()->is('job') ? 'text-primary' : '' }}" href="/job">
                                        <span class="ml-1 item-text">Job</span>
                                   </a>
                              </li>
                              <li class="nav-item">
                                   <a class="nav-link pl-3 {{ request()->is('lamaran') ? 'text-primary' : '' }}" href="/lamaran">
                                        <span class="ml-1 item-text">lamaran</span>
                                   </a>
                              </li>
                         </ul>
                    </li>
                    <li class="nav-item w-100 {{ request()->is('kontrak-kerja') ? 'active' : '' }}">
                         <a class="nav-link" href="/kontrak-kerja">
                              <i class="fe fe-paperclip fe-16"></i>
                              <span class="ml-3 item-text">Kontrak Kerja</span>
                         </a>
                    </li>
               </ul>

               <p class="text-muted nav-heading mt-3 mb-1"><span>Working</span></p>
               <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100 {{ request()->is('activity') ? 'active' : '' }}">
                         <a class="nav-link" href="/activity">
                              <i class="fe fe-activity fe-16"></i>
                              <span class="ml-3 item-text">Activity</span>
                         </a>
                    </li>
                    <li class="nav-item w-100 {{ request()->is('evaluasi-kinerja') ? 'active' : '' }}">
                         <a class="nav-link" href="/evaluasi-kinerja">
                              <i class="fe fe-monitor fe-16"></i>
                              <span class="ml-3 item-text">Evaluasi</span>
                         </a>
                    </li>
               </ul>

               <p class="text-muted nav-heading mt-3 mb-1"><span>Human</span></p>
               <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100 {{ request()->is('pelamar') ? 'active' : '' }}">
                         <a class="nav-link" href="/pelamar">
                              <i class="fe fe-user-plus fe-16"></i>
                              <span class="ml-3 item-text">Pelamar</span>
                         </a>
                    </li>
                    <li class="nav-item w-100 {{ request()->is('calon-karyawan') ? 'active' : '' }}">
                         <a class="nav-link" href="/calon-karyawan">
                              <i class="fe fe-user-check fe-16"></i>
                              <span class="ml-3 item-text">Calon Karyawan</span>
                         </a>
                    </li>
                    <li class="nav-item w-100 {{ request()->is('karyawan') ? 'active' : '' }}">
                         <a class="nav-link" href="/karyawan">
                              <i class="fe fe-users fe-16"></i>
                              <span class="ml-3 item-text">Karyawan</span>
                         </a>
                    </li>
               </ul>

               <p class="text-muted nav-heading mt-3 mb-1"><span>Settings</span></p>
               <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100 {{ request()->is('setting/perusahaan') ? 'active' : '' }}">
                         <a class="nav-link" href="/setting/perusahaan">
                              <i class="fe fe-globe fe-16"></i>
                              <span class="ml-3 item-text">Perusahaan</span>
                         </a>
                    </li>
                    <li class="nav-item w-100 {{ request()->is('setting/hak-akses') ? 'active' : '' }}">
                         <a class="nav-link" href="/setting/hak-akses">
                              <i class="fe fe-zap fe-16"></i>
                              <span class="ml-3 item-text">Hak Akses</span>
                         </a>
                    </li>
               </ul>
          @elseif (auth()->user()->role === "Manager Divisi" || auth()->user()->role === "Karyawan")
               <p class="text-muted nav-heading mt-3 mb-1"><span>Working</span></p>
               <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100 {{ request()->is('activity') ? 'active' : '' }}">
                         <a class="nav-link" href="/activity">
                              <i class="fe fe-activity fe-16"></i>
                              <span class="ml-3 item-text">Activity</span>
                         </a>
                    </li>
                    <li class="nav-item w-100 {{ request()->is('evaluasi-kinerja') ? 'active' : '' }}">
                         <a class="nav-link" href="/evaluasi-kinerja">
                              <i class="fe fe-monitor fe-16"></i>
                              <span class="ml-3 item-text">Evaluasi</span>
                         </a>
                    </li>
               </ul>

               <p class="text-muted nav-heading mt-3 mb-1"><span>Recruitments</span></p>
               <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown {{ request()->is('job') || request()->is('lamaran') ? 'active' : '' }}">
                         <a href="#recruitments" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                              <i class="fe fe-award fe-16"></i>
                              <span class="ml-3 item-text">Recruitments</span><span class="sr-only">(current)</span>
                         </a>
                         <ul class="collapse list-unstyled pl-4 w-100" id="recruitments">
                              <li class="nav-item">
                                   <a class="nav-link pl-3  {{ request()->is('job') ? 'text-primary' : '' }}" href="/job">
                                        <span class="ml-1 item-text">Job</span>
                                   </a>
                              </li>
                              <li class="nav-item">
                                   <a class="nav-link pl-3 {{ request()->is('lamaran') ? 'text-primary' : '' }}" href="/lamaran">
                                        <span class="ml-1 item-text">lamaran</span>
                                   </a>
                              </li>
                         </ul>
                    </li>
                    <li class="nav-item w-100 {{ request()->is('kontrak-kerja') ? 'active' : '' }}">
                         <a class="nav-link" href="/kontrak-kerja">
                              <i class="fe fe-paperclip fe-16"></i>
                              <span class="ml-3 item-text">Kontrak Kerja</span>
                         </a>
                    </li>
               </ul>
          @elseif (auth()->user()->role === "Manager Divisi" || auth()->user()->role === "Karyawan")
               <p class="text-muted nav-heading mt-3 mb-1"><span>Working</span></p>
               <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100 {{ request()->is('activity') ? 'active' : '' }}">
                         <a class="nav-link" href="/activity">
                              <i class="fe fe-activity fe-16"></i>
                              <span class="ml-3 item-text">Activity</span>
                         </a>
                    </li>
                    <li class="nav-item w-100 {{ request()->is('evaluasi-kinerja') ? 'active' : '' }}">
                         <a class="nav-link" href="/evaluasi-kinerja">
                              <i class="fe fe-monitor fe-16"></i>
                              <span class="ml-3 item-text">Evaluasi</span>
                         </a>
                    </li>
               </ul>

               <p class="text-muted nav-heading mt-3 mb-1"><span>Recruitments</span></p>
               <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown {{ request()->is('job') || request()->is('lamaran') ? 'active' : '' }}">
                         <a href="#recruitments" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                              <i class="fe fe-award fe-16"></i>
                              <span class="ml-3 item-text">Recruitments</span><span class="sr-only">(current)</span>
                         </a>
                         <ul class="collapse list-unstyled pl-4 w-100" id="recruitments">
                              <li class="nav-item">
                                   <a class="nav-link pl-3  {{ request()->is('job') ? 'text-primary' : '' }}" href="/job">
                                        <span class="ml-1 item-text">Job</span>
                                   </a>
                              </li>
                              <li class="nav-item">
                                   <a class="nav-link pl-3 {{ request()->is('lamaran') ? 'text-primary' : '' }}" href="/lamaran">
                                        <span class="ml-1 item-text">lamaran</span>
                                   </a>
                              </li>
                         </ul>
                    </li>
                    <li class="nav-item w-100 {{ request()->is('kontrak-kerja') ? 'active' : '' }}">
                         <a class="nav-link" href="/kontrak-kerja">
                              <i class="fe fe-paperclip fe-16"></i>
                              <span class="ml-3 item-text">Kontrak Kerja</span>
                         </a>
                    </li>
               </ul>
          @elseif (auth()->user()->role === "Pelamar")
               <p class="text-muted nav-heading mt-3 mb-1"><span>Recruitments</span></p>
               <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown {{ request()->is('job') || request()->is('lamaran') ? 'active' : '' }}">
                         <a href="#recruitments" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                              <i class="fe fe-award fe-16"></i>
                              <span class="ml-3 item-text">Recruitments</span><span class="sr-only">(current)</span>
                         </a>
                         <ul class="collapse list-unstyled pl-4 w-100" id="recruitments">
                              <li class="nav-item">
                                   <a class="nav-link pl-3  {{ request()->is('job') ? 'text-primary' : '' }}" href="/job">
                                        <span class="ml-1 item-text">Job</span>
                                   </a>
                              </li>
                              <li class="nav-item">
                                   <a class="nav-link pl-3 {{ request()->is('lamaran') ? 'text-primary' : '' }}" href="/lamaran">
                                        <span class="ml-1 item-text">lamaran</span>
                                   </a>
                              </li>
                         </ul>
                    </li>
                    <li class="nav-item w-100 {{ request()->is('kontrak-kerja') ? 'active' : '' }}">
                         <a class="nav-link" href="/kontrak-kerja">
                              <i class="fe fe-paperclip fe-16"></i>
                              <span class="ml-3 item-text">Kontrak Kerja</span>
                         </a>
                    </li>
               </ul>
          @endif
     </nav>
</aside>