<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Exposición QA & CI/CD con Laravel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Animaciones -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Íconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #e8f5e9);
            color: #333;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        h1 {
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .btn-custom {
            transition: all 0.3s ease;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-custom:hover {
            transform: scale(1.1);
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
            background: #fff;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        footer {
            margin-top: 60px;
            text-align: center;
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
<div class="container py-5 text-center">

    <h1 class="animate__animated animate__fadeInDown mb-3">🚀 Exposición: QA & CI/CD con Laravel</h1>
    <p class="lead animate__animated animate__fadeInUp mb-5">
        Aprende cómo implementar <strong>control de calidad, automatización de pruebas y despliegue continuo</strong>
        en proyectos Laravel con un enfoque ágil y profesional.
<br>

       <div class="my-4 p-3 bg-white rounded shadow-sm animate__animated animate__fadeIn">
            <h3 class="text-primary mb-3">👥 Integrantes del Equipo</h3>
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card border-0 mb-3">
                        <div class="card-body">
                            <i class="bi bi-person-circle text-primary fs-1"></i>
                            <h5 class="card-title mt-2">Jesus Leguizamo</h5>
                            <p class="card-text text-muted">Estudiante</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 mb-3">
                        <div class="card-body">
                            <i class="bi bi-person-circle text-success fs-1"></i>
                            <h5 class="card-title mt-2">Jackeline Garcia</h5>
                            <p class="card-text text-muted">estudiante</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 mb-3">
                        <div class="card-body">
                            <i class="bi bi-person-circle text-warning fs-1"></i>
                            <h5 class="card-title mt-2">Stiven Cuero</h5>
                            <p class="card-text text-muted">Estudiante</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </p>

    <div class="row justify-content-center g-4">

        <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
            <div class="card p-4">
                <i class="bi bi-git text-danger fs-1 mb-3"></i>
                <h4>GitFlow y CI/CD</h4>
                <p>Organiza tu flujo de trabajo con GitFlow y pipelines automáticos para CI/CD.</p>
                <a href="{{ route('gitflow') }}" class="btn btn-custom btn-outline-danger mt-3">Ver más</a>
            </div>
        </div>

        <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card p-4">
                <i class="bi bi-gear text-success fs-1 mb-3"></i>
                <h4>Automatización y Pruebas</h4>
                <p>Configura GitHub Actions o GitLab CI para ejecutar pruebas automáticas y validaciones.</p>
                <a href="{{ route('automatizacion') }}" class="btn btn-custom btn-outline-success mt-3">Explorar</a>
            </div>
        </div>

        <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
            <div class="card p-4">
                <i class="bi bi-people text-warning fs-1 mb-3"></i>
                <h4>Roles y Responsabilidades</h4>
                <p>Descubre los roles clave en QA, CI/CD y su papel en la calidad del software.</p>
                <a href="{{ route('roles') }}" class="btn btn-custom btn-outline-warning mt-3">Ver roles</a>
            </div>
        </div>

        <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
            <div class="card p-4">
                <i class="bi bi-code-slash text-info fs-1 mb-3"></i>
                <h4>Ejemplo Completo</h4>
                <p>Observa un pipeline real con Laravel: test, build y despliegue automatizado.</p>
                <a href="{{ route('ejemplo') }}" class="btn btn-custom btn-outline-info mt-3">Ir al ejemplo</a>
            </div>
        </div>

    </div>

    <div class="text-center mt-5" data-aos="zoom-in">
        <img src="https://miro.medium.com/v2/resize:fit:1400/1*hCk-9TVVY0hA1omQKoQG6w.png"
             class="img-fluid rounded shadow-lg animate__animated animate__fadeInUp"
             style="max-width: 900px;">
        <p class="mt-3 text-muted fst-italic">El flujo de trabajo moderno combina GitFlow con CI/CD para asegurar calidad continua.</p>
    </div>

    <footer class="mt-5">
        <p> <strong>JD</strong> — Proyecto QA & CI/CD con Laravel 💻</p>
    </footer>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>
</body>
</html>

