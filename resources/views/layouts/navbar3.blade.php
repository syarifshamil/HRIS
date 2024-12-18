<nav class="topnav navbar navbar-light bg-white">
     <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
          <i class="fe fe-menu navbar-toggler-icon"></i>
     </button>
     <a href="/" class="nav-link text-muted mr-auto">Home</a>
     <ul class="nav">
          <li class="nav-item">
               <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="dark">
                    <i class="fe fe-sun fe-16"></i>
               </a>
          </li>
          <li class="nav-item dropdown">
               <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="avatar avatar-sm mt-2">
                         @php
                              $dataPribadi = null;
                              if (auth()->check()) {
                                   $dataPribadi = \App\Models\DataPribadi::where('user_id', auth()->user()->id)->first();
                              }
                         @endphp
                         @if(!empty($dataPribadi->scan_pas_foto)) 
                              <img class="avatar-img rounded-circle" src="{{ asset('storage/' . $dataPribadi->scan_pas_foto) }}" alt="foto profil">
                         @else
                              <img class="avatar-img rounded-circle" src="{{ asset('img/orang.png') }}" alt="foto profil">
                         @endif
                         {{-- <img src="{{ asset('dark/assets/avatars/face-1.jpg') }}" alt="..." class="avatar-img rounded-circle"> --}}
                    </span>
               </a>
               <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                    <a class="dropdown-item" href="#">Profile</a>
                    <a class="dropdown-item" href="#">Data Pribadi</a>
                    <form action="{{ route('logout') }}" method="POST">
                         @csrf
                         <button class="dropdown-item text-danger" type="submit">Logout</button>
                    </form>
               </div>
          </li>
     </ul>
</nav>