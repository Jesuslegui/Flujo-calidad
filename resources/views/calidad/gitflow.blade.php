@extends('layouts.app')

@section('content')
<style>
    .fade-in { animation: fadeIn 1.2s ease-in-out; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .highlight {
        background-color: #e8f0fe;
        border-left: 5px solid #007bff;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .zoom-img { transition: transform 0.4s; }
    .zoom-img:hover { transform: scale(1.05); }

    .step-box {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }

    .step-box:hover {
        background: #e3f2fd;
        transform: scale(1.02);
    }

    .emoji { font-size: 1.3rem; }

    pre {
        background-color: #1e1e1e;
        color: #f8f8f2;
        border-radius: 10px;
        padding: 15px;
        overflow-x: auto;
    }
</style>

<div class="container py-5 fade-in">
    <h2 class="text-primary text-center mb-4 animate__animated animate__fadeInDown">
        🔹 GitFlow y CI/CD: Flujo de trabajo paso a paso
    </h2>

    <div class="highlight mb-4 animate__animated animate__fadeInUp">
        <p><strong>GitFlow</strong> organiza el desarrollo mediante ramas con roles claros. Aunque los flujos basados en tronco son más populares hoy, GitFlow sigue siendo útil para mantener historial y control de versiones.</p>
        <p>Popularizado por Vincent Driessen (<a href="https://nvie.com/posts/a-successful-git-branching-model/" target="_blank">nvie.com</a>).</p>
    </div>

    <h3 class="text-secondary mt-4">🏷 Ramas principales en GitFlow</h3>
    <ul>
        <li><strong>main:</strong> versión estable lista para producción.</li>
        <li><strong>develop:</strong> integración de nuevas funcionalidades.</li>
        <li><strong>feature/*:</strong> nuevas características o funcionalidades.</li>
        <li><strong>release/*:</strong> preparación de una versión final.</li>
        <li><strong>hotfix/*:</strong> correcciones urgentes en producción.</li>
    </ul>

    <div class="text-center my-4">
        <img src="https://nvie.com/img/git-model@2x.png" class="img-fluid rounded shadow zoom-img" alt="GitFlow">
        <p class="text-muted mt-2">Diagrama visual de GitFlow</p>
    </div>

    <h3 class="text-primary mt-5">⚙️ ¿Qué es CI/CD y para qué sirve?</h3>
    <div class="highlight my-3">
        <p><strong>CI/CD</strong> significa:</p>
        <ul>
            <li><strong>CI - Integración Continua:</strong> Cada cambio en el código es automáticamente probado y validado. Detecta errores rápidamente y mantiene la calidad del proyecto.</li>
            <li><strong>CD - Despliegue Continuo:</strong> Una vez que las pruebas pasan, los cambios se despliegan automáticamente al entorno de producción o staging.</li>
        </ul>
        <p><strong>Funciones principales:</strong></p>
        <ul>
            <li>💻 Ejecutar pruebas unitarias y de integración.</li>
            <li>🛠 Verificar la calidad del código (linting, análisis estático).</li>
            <li>📦 Automatizar despliegues seguros y consistentes.</li>
            <li>📊 Mantener un historial de cambios confiable y rastreable.</li>
        </ul>
        <div class="text-center my-4">
            <img src="https://edteam-media.s3.amazonaws.com/blogs/original/c81f85dc-fb74-43ff-a9a9-10d1e96aef25.png" class="img-fluid rounded shadow zoom-img" alt="Diagrama CI/CD">
            <p class="text-muted mt-2">Diagrama del flujo CI/CD</p>
        </div>
    </div>

    <h3 class="text-primary mt-5">💡 Flujo de trabajo con ramas feature</h3>
    <div class="text-center my-3">
        <img src="https://wac-cdn.atlassian.com/dam/jcr:34c86360-8dea-4be4-92f7-6597d4d5bfae/02%20Feature%20branches.svg?cdnVersion=3032" 
             class="img-fluid rounded shadow zoom-img" 
             alt="Feature branches GitFlow">
        <p class="text-muted mt-2">Visualización del flujo de ramas feature en GitFlow</p>
    </div>

    <div class="step-box mt-3">
        <h5 class="text-secondary">Creación y fusión de una feature</h5>
        <pre>
# Crear feature desde develop
git checkout develop
git checkout -b feature/login

# Trabajar en la feature
# commits aquí...

# Cuando la feature está lista, fusionar a develop
git checkout develop
git merge feature/login

# Eliminar rama local
git branch -d feature/login

# Con git-flow
git flow feature start login
# trabajo normal
git flow feature finish login
        </pre>
    </div>

    <h3 class="text-primary mt-5">📦 Ramas release</h3>
    <div class="step-box mt-3">
        <pre>
# Crear release desde develop
git checkout develop
git checkout -b release/1.0.0

# Ajustes finales, corrección de bugs menores
# commits aquí...

# Fusionar release a main y etiquetar versión
git checkout main
git merge release/1.0.0
git tag v1.0.0

# También fusionar de vuelta a develop
git checkout develop
git merge release/1.0.0

# Con git-flow
git flow release start 1.0.0
# ajustes
git flow release finish 1.0.0
        </pre>
    </div>

    <h3 class="text-primary mt-5">🛠 Ramas hotfix</h3>
    <div class="step-box mt-3">
        <pre>
# Crear hotfix desde main
git checkout main
git checkout -b hotfix/critical-bug

# Solución de errores
# commits aquí...

# Fusionar a main y develop
git checkout main
git merge hotfix/critical-bug
git checkout develop
git merge hotfix/critical-bug
git branch -d hotfix/critical-bug

# Con git-flow
git flow hotfix start critical-bug
# corregir bug
git flow hotfix finish critical-bug
        </pre>
    </div>

    <div class="highlight my-4">
        <h5 class="text-success">✅ Beneficios de GitFlow + CI/CD</h5>
        <ul>
            <li>Mantiene historial claro de desarrollo y producción.</li>
            <li>Detecta errores rápido y asegura calidad en cada commit.</li>
            <li>Automatiza despliegues seguros y consistentes.</li>
            <li>Facilita revisiones de código y colaboración entre equipos.</li>
            <li>Separación clara de features, releases y hotfixes.</li>
        </ul>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('automatizacion') }}" class="btn btn-success btn-lg px-5 py-3 shadow-lg">
            ➡️ Siguiente: Automatización de verificaciones
        </a>
    </div>
</div>
@endsection
