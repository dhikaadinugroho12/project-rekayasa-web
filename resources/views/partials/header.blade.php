<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="{{ url('/') }}">
            UNPAM - Sistem Informasi
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link">Home</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/profile') }}" class="nav-link">Profile</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/project') }}" class="nav-link">Project</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/about') }}" class="nav-link">About</a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/admin') }}" class="nav-link">Admin</a>
                </li>

                @guest
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link">Login</a>
                    </li>
                @else
                    <li class="nav-item">
                        <form action="{{ route('actionLogout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link border-0 bg-transparent">
                                Logout
                            </button>
                        </form>
                    </li>
                @endguest

            </ul>
        </div>

    </div>
</nav>
