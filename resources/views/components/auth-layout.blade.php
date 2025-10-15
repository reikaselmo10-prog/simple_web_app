<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>{{ $title }} - {{ config('app.name') }}</title>
</head>

<body style="background-color: #588cf4ff;">
    <nav class="navbar navbar-expand-sm navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container-fluid">
            <!-- Logo + App Name -->
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/blue.png') }}" 
                     alt="BSU Logo" 
                     style="height: 40px; width: auto; margin-right: 10px;">
                ProjectEve
            </a>

            <!-- Toggle for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Links -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    @guest
                        <li class="nav-item me-2">
                            <a href="{{ route('login.form') }}" class="btn btn-outline-light btn-sm px-3">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register.form') }}" class="btn btn-primary btn-sm px-3">
                                <i class="bi bi-person-plus"></i> Register
                            </a>
                        </li>
                    @endguest

                    @auth
                        <li class="nav-item me-2">
                            <a href="{{ route('dashboard') }}" class="btn btn-success btn-sm px-3">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm px-3">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="bg-img" style="margin-top: 80px;">
        {{ $slot }}
    </main>

    <footer class="footer bg-dark text-white py-3 text-center mt-5">
        <p class="mb-0">&copy; 2025 ProjectEve. All rights reserved BSIT III.</p>
    </footer>

    <!-- Bootstrap & Icons -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</body>
</html>
