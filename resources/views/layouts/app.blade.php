<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>QA & CI/CD Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .navbar-brand {
            font-weight: 600;
            font-size: 1.3rem;
        }
        .nav-link {
            color: #ddd !important;
            margin-right: 10px;
            transition: color 0.3s ease-in-out;
        }
        .nav-link:hover, .nav-link.active {
            color: #00ff8c !important;
        }
        footer {
            background: #222;
            color: #ccc;
            padding: 20px 0;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('inicio') }}">Laravel QA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">Inicio</a>
                <a class="nav-link {{ request()->routeIs('gitflow') ? 'active' : '' }}" href="{{ route('gitflow') }}">GitFlow</a>
                <a class="nav-link {{ request()->routeIs('automatizacion') ? 'active' : '' }}" href="{{ route('automatizacion') }}">Pipelines</a>
                <a class="nav-link {{ request()->routeIs('validaciones') ? 'active' : '' }}" href="{{ route('validaciones') }}">Validaciones</a>
                <a class="nav-link {{ request()->routeIs('roles') ? 'active' : '' }}" href="{{ route('roles') }}">Roles</a>
                <a class="nav-link {{ request()->routeIs('ejemplo') ? 'active' : '' }}" href="{{ route('ejemplo') }}">Ejemplo</a>
            </div>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="text-center">
    <p> 2025 QA & CI/CD Laravel – Desarrollado por J</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
