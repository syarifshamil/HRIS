<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top">
    <div class="text-center d-md-inline">
        <button class="btn btn-outline-primary btn-sm" id="sidebarToggle"><i class="fa fa-bars"></i></i></button>
    </div>
    <a href="/" class="nav-link">Home</a>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">
        @auth
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ auth()->user()->name }}</span>
                @php
                    $dataPribadi = \App\Models\DataPribadi::where('user_id', auth()->user()->id)->first();
                @endphp
                @if(!empty($dataPribadi->scan_pas_foto)) 
                    <img class="img-profile rounded-circle" src="{{ asset('storage/' . $dataPribadi->scan_pas_foto) }}" alt="foto profil">
                @else
                    <i class="bi bi-person-circle"></i>
                @endif
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="userDropdown">
                <a class="dropdown-item" href="/profile">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile
                </a>
                <a class="dropdown-item" href="/data-pribadi">
                    <i class="bi bi-folder-fill fa-sm fa-fw mr-2 text-gray-400"></i> Data Pribadi
                </a>
                <div class="dropdown-divider"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="dropdown-item" type="submit">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                    </button>
                </form>
            </div>
        </li>   
        @endauth

        @guest
        <li class="nav-item no-arrow">
            <a class="nav-link" href="/login">
                <span class="mr-2  d-lg-inline text-gray-600 small">Login</span>
            </a>
        </li>  
        @endguest
    </ul>

</nav>