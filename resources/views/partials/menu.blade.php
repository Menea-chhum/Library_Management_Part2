<nav class="navbar navbar-expand-lg navbar-dark shadow-sm"
     style="background-color: #343a40;">

    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            <i class="bi bi-book-half me-2 text-warning"></i>
            RUPP Library
        </a>

        <!-- Mobile menu button -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation links -->
        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ url('/') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                       href="{{ url('/about') }}">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
                       href="{{ route('books.index') }}">
                        Books
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}"
                       href="{{ route('members.index') }}">
                        Members
                    </a>
                </li>

            </ul>

            <!-- New Book button -->
            <a href="{{ route('books.create') }}"
               class="btn btn-warning btn-sm">
                <i class="bi bi-plus-lg me-1"></i>
                New Book
            </a>

        </div>
    </div>
</nav>

<style>
    .navbar .nav-link {
        color: #adb5bd;
        margin: 0 4px;
    }

    .navbar .nav-link:hover,
    .navbar .nav-link.active {
        color: #ffc107;
    }
</style>
