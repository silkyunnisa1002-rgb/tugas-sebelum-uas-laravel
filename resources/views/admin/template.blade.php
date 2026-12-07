<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | {{ $profil->nama_usaha }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdf6f8; font-family: 'Poppins', system-ui, sans-serif; }

        .admin-sidebar {
            width: 250px; background: linear-gradient(180deg, #7a1f3d, #a61e4d);
            color: #fff; min-height: 100vh; position: fixed; top: 0; left: 0; padding-top: 20px; z-index: 10;
        }
        .admin-sidebar .brand { font-family: 'Playfair Display', serif; font-size: 1.35rem; }
        .admin-sidebar .nav-link { color: #ffd9e4; padding: 11px 22px; border-left: 4px solid transparent; }
        .admin-sidebar .nav-link:hover { background: rgba(255,255,255,.1); color: #fff; }
        .admin-sidebar .nav-link.active { background: rgba(255,255,255,.18); color: #fff; border-left-color: #fff; font-weight: 600; }
        .admin-sidebar .nav-link i { width: 24px; display: inline-block; }

        .admin-content { margin-left: 250px; padding: 28px; }
        .topbar { background: #fff; border-radius: 14px; padding: 14px 22px; box-shadow: 0 2px 10px rgba(0,0,0,.05); }

        .stat-card { border: 0; border-radius: 16px; color: #fff; }
        .stat-card .icon { font-size: 2.4rem; opacity: .35; }
        .card { border-radius: 16px; }
        .btn-rose { background: #d6336c; border-color: #d6336c; color: #fff; }
        .btn-rose:hover { background: #a61e4d; border-color: #a61e4d; color: #fff; }
        .thumb-sm { width: 64px; height: 50px; object-fit: cover; border-radius: 8px; }

        @media (max-width: 768px) {
            .admin-sidebar { width: 100%; position: relative; min-height: auto; padding-bottom: 10px; }
            .admin-content { margin-left: 0; padding: 16px; }
        }
    </style>
</head>

<body>
    <div class="admin-sidebar shadow">
        <h4 class="text-center brand pb-3 border-bottom border-light border-opacity-25">
            <i class="bi bi-flower1"></i> Admin Panel
        </h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}" href="{{ route('admin.home') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}" href="{{ route('admin.profil.index') }}"><i class="bi bi-shop"></i> Profil Perusahaan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}" href="{{ route('admin.produk.index') }}"><i class="bi bi-bag-heart"></i> Produk</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}" href="{{ route('admin.artikel.index') }}"><i class="bi bi-newspaper"></i> Artikel</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}"><i class="bi bi-images"></i> Galeri</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}"><i class="bi bi-brush"></i> Portofolio</a>
            </li>
            <li class="nav-item mt-3 border-top border-light border-opacity-25 pt-2">
                <a class="nav-link" href="{{ url('/') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
            </li>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link bg-transparent border-0 w-100 text-start"><i class="bi bi-box-arrow-left"></i> Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <div class="admin-content">
        <div class="topbar d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">@yield('title', 'Admin Dashboard')</h4>
            <span class="text-muted fw-semibold"><i class="bi bi-person-circle"></i> Halo, {{ auth()->user()->name ?? 'Administrator' }}</span>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali input Anda:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        // Terapkan DataTables ke semua tabel ber-class .datatable
        $(function () {
            $('.datatable').DataTable({
                language: {
                    search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data', zeroRecords: 'Data tidak ditemukan',
                    paginate: { previous: '‹', next: '›' }
                },
                columnDefs: [{ orderable: false, targets: 'no-sort' }]
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
