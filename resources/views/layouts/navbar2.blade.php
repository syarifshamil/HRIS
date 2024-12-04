<nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand" href="#page-top">Human Resource Information System</a>
        <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto my-2 my-lg-0">
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Contact</a></li>
                <li class="nav-item">
                    @if (Route::has('login'))
                        @auth
                        <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                </li>
                <li class="nav-item">
                    @else
                    <a href="{{ route('login') }}" class="nav-link">Log in</a>
                    <li class="nav-item">
                        @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-link">Register</a>
                            @endif
                        @endauth
                    </li>
                </li>
            </ul>
        </div>
        @endif
    </div>
</nav>