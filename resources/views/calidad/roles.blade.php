@extends('layouts.app')

@section('content')
<style>
    /* Animaciones y estilos */
    .fade-in { animation: fadeIn 1.2s ease-in-out; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .highlight {
        background-color: #e8f0fe;
        border-left: 5px solid #0d6efd;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    .card-role {
        border: none;
        border-radius: 15px;
        transition: all 0.3s;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .card-role:hover {
        transform: scale(1.03);
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }

    .emoji { font-size: 1.5rem; }
</style>

<div class="container py-5 fade-in">
    <h2 class="text-primary text-center mb-4 animate__animated animate__fadeInDown">
        👥 Roles y Responsabilidades en la Gestión de Calidad
    </h2>

    <div class="highlight mb-5">
        <p>
            La <strong>gestión de calidad</strong> en el desarrollo de software busca asegurar que los productos entregados 
            cumplan con los estándares definidos y satisfagan las expectativas del cliente.
        </p>
        <p>
            Para lograrlo, se establecen <strong>roles y responsabilidades</strong> dentro del equipo, cada uno con tareas específicas
            dentro del proceso de desarrollo, revisión y despliegue (QA, CI/CD, GitFlow, etc.).
        </p>
    </div>

    <h3 class="text-secondary text-center mb-4">🧩 Principales Roles en un Equipo de Desarrollo Ágil</h3>

    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card card-role p-4 bg-light">
                <div class="emoji mb-2">👨‍💻</div>
                <h5 class="fw-bold">Desarrollador</h5>
                <p>Escribe y mantiene el código fuente.  
                Implementa nuevas funciones siguiendo buenas prácticas y realiza pruebas unitarias.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-role p-4 bg-light">
                <div class="emoji mb-2">🧪</div>
                <h5 class="fw-bold">QA (Quality Assurance)</h5>
                <p>Verifica que el sistema funcione correctamente mediante pruebas manuales y automáticas.  
                Reporta errores y evalúa la calidad del código antes del despliegue.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-role p-4 bg-light">
                <div class="emoji mb-2">⚙️</div>
                <h5 class="fw-bold">DevOps / CI-CD Engineer</h5>
                <p>Automatiza los pipelines, la ejecución de pruebas y los despliegues.  
                Se asegura de que el flujo CI/CD funcione correctamente.</p>
            </div>
        </div>
    </div>

    <div class="row g-4 text-center mt-3">
        <div class="col-md-4">
            <div class="card card-role p-4 bg-light">
                <div class="emoji mb-2">🧠</div>
                <h5 class="fw-bold">Líder Técnico</h5>
                <p>Define los estándares de código, revisa pull requests y orienta al equipo en decisiones técnicas críticas.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-role p-4 bg-light">
                <div class="emoji mb-2">📋</div>
                <h5 class="fw-bold">Scrum Master</h5>
                <p>Facilita la metodología ágil, eliminando obstáculos y asegurando que el equipo trabaje de forma eficiente.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-role p-4 bg-light">
                <div class="emoji mb-2">💬</div>
                <h5 class="fw-bold">Product Owner</h5>
                <p>Representa la voz del cliente, prioriza tareas y valida que el producto cumpla los requisitos del negocio.</p>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <div class="text-center">
        <h4 class="text-primary mb-3">🎯 Cómo se relacionan con CI/CD y QA</h4>
        <img src="https://ctf-cci-com.imgix.net/2YYx9A4cTyRSC9LoXusmuX/453b7e62a3a8a7c7cf4ef48e135dd2ec/2023-10-13_devops_symbol.png?ixlib=rb-3.2.1&w=2000&auto=format&fit=max&q=60"
             class="img-fluid rounded shadow zoom-img" alt="Roles en CI/CD">
        <p class="mt-3 text-muted">
            Cada rol colabora en el flujo CI/CD para garantizar entregas rápidas, seguras y de alta calidad.
        </p>
    </div>

    <div class="highlight my-5">
        <h5 class="text-success">💡 Ejemplo Práctico:</h5>
        <p>
            Durante una actualización del sistema:
        </p>
        <ul>
            <li>👨‍💻 El <strong>desarrollador</strong> crea una rama <code>feature/nueva-funcion</code> y sube su código.</li>
            <li>🤖 El pipeline CI/CD ejecuta <code>php artisan test</code> automáticamente.</li>
            <li>🧪 El <strong>QA</strong> valida manualmente las funcionalidades.</li>
            <li>⚙️ El <strong>DevOps</strong> supervisa el despliegue si todo pasa correctamente.</li>
            <li>💬 El <strong>Product Owner</strong> revisa y aprueba la entrega final.</li>
        </ul>
    </div>

    <div class="text-center my-5">
        <a href="{{ route('ejemplo') }}" class="btn btn-info btn-lg px-5 py-3 shadow-lg">
            ➡️ Ver ejemplo completo con Laravel
        </a>
    </div>
</div>
@endsection
