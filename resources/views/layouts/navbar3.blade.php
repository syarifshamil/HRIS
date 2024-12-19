<nav class="topnav navbar navbar-light bg-white">
     <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
          <i class="fe fe-menu navbar-toggler-icon"></i>
     </button>
     <a href="/" class="nav-link text-muted mr-auto">Home</a>
     @auth
          <span class="nav-link text-muted mr-auto">{{ auth()->user()->role }}</span>
     @endauth
     <ul class="nav">
          <li class="nav-item">
               <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="dark">
                    <i class="fe fe-sun fe-16"></i>
               </a>
          </li>

          <li class="nav-item dropdown">
               <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    @auth
                         <span class="item-text mr-2">{{ auth()->user()->name }}</span>
                    @endauth
                    <span class="avatar avatar-sm mt-2">
                         <img src="{{ asset('img/icons/user-circle.svg') }}" alt="..." class="avatar-img rounded-circle">
                    </span>
               </a>
               <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                    @guest
                         <a class="dropdown-item" href="login">Login</a>
                    @endguest
                    @auth
                         <a class="dropdown-item" href="/profile">Profile</a>
                         <a class="dropdown-item" href="/data-pribadi">Data Pribadi</a>
                         <form action="{{ route('logout') }}" method="POST">
                              @csrf
                              <button class="dropdown-item text-danger" type="submit">Logout</button>
                         </form>
                    @endauth
               </div>
          </li>
     </ul>
</nav>