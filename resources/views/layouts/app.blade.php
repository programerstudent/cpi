<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPK CPI - @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">SPK CPI</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('kriteria.index') }}">Data Kriteria</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('alternatif.index') }}">Data Alternatif</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('penilaian.index') }}">Penilaian</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Hasil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Profil</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="#">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </div>

    <footer class="text-center mt-5 mb-3 text-muted">
        <small>&copy; {{ date('Y') }} Aplikasi SPK CPI - Dibuat dengan Laravel & Bootstrap</small>
    </footer>

    <!-- Bootstrap JS Bundle CDN (diperlukan untuk navbar dan alert) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
