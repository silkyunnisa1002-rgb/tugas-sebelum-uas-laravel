<nav class="navbar navbar-expand-lg navbar-florist sticky-top">
    <div class="container">

        <a class="navbar-brand brand-font" href="{{ url('/') }}">
            <i class="bi bi-flower1"></i> {{ $profil->nama_usaha }}
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active fw-bold' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('produk*') ? 'active fw-bold' : '' }}" href="{{ route('produk.index') }}">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('project*') ? 'active fw-bold' : '' }}" href="{{ route('project.index') }}">Portofolio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('galeri*') ? 'active fw-bold' : '' }}" href="{{ route('galeri.index') }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('artikel*') ? 'active fw-bold' : '' }}" href="{{ route('artikel.index') }}">Artikel</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('about') ? 'active fw-bold' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-rose btn-sm" href="{{ url('/admin') }}">
                        <i class="bi bi-person-lock"></i> Admin
                    </a>
                </li>
            </ul>
        </div>

    </div>
</nav>
