<footer class="footer-florist">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="brand-font"><i class="bi bi-flower1"></i> {{ $profil->nama_usaha }}</h5>
                <p>{{ $profil->tagline }}</p>
            </div>
            <div class="col-lg-3 col-6">
                <h5>Menu</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('produk.index') }}">Produk</a></li>
                    <li><a href="{{ route('project.index') }}">Portofolio</a></li>
                    <li><a href="{{ route('galeri.index') }}">Galeri</a></li>
                    <li><a href="{{ route('artikel.index') }}">Artikel</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                </ul>
            </div>
            <div class="col-lg-5 col-6">
                <h5>Hubungi Kami</h5>
                <p class="mb-1"><i class="bi bi-geo-alt"></i> {{ $profil->alamat }}</p>
                <p class="mb-1"><i class="bi bi-telephone"></i> {{ $profil->telepon }}</p>
                <p class="mb-1"><i class="bi bi-envelope"></i> {{ $profil->email }}</p>
                @if ($profil->instagram)
                    <p class="mb-1"><i class="bi bi-instagram"></i>
                        <a href="https://instagram.com/{{ ltrim($profil->instagram, '@') }}" target="_blank">{{ '@' . ltrim($profil->instagram, '@') }}</a>
                    </p>
                @endif
                <p class="mb-0"><i class="bi bi-clock"></i> {{ $profil->jam_operasional }}</p>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <div class="d-flex flex-wrap justify-content-between small">
            <span>&copy; {{ date('Y') }} {{ $profil->nama_usaha }}. All rights reserved.</span>
            <a href="{{ url('/profile') }}">Profil Pengembang</a>
        </div>
    </div>
</footer>
