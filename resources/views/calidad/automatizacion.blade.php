@extends('layouts.app')

@section('content')
<style>
    .fade-in { animation: fadeIn 1.2s ease-in-out; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .highlight {
        background-color: #e8f5e9;
        border-left: 5px solid #28a745;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .zoom-img { transition: transform 0.4s; }
    .zoom-img:hover { transform: scale(1.05); }

    pre {
        background-color: #1e1e1e;
        color: #f8f8f2;
        border-radius: 10px;
        padding: 15px;
        overflow-x: auto;
    }

    .section-title {
        color: #198754;
        font-weight: bold;
        margin-top: 2rem;
    }
</style>

<div class="container py-5 fade-in">
    <h2 class="text-success text-center mb-4 animate__animated animate__fadeInDown">
        ⚙️ Automatización de verificaciones con Pipelines (GitHub Actions / GitLab CI)
    </h2>

    <div class="highlight mb-4 animate__animated animate__fadeInUp">
        <p>La <strong>automatización de verificaciones</strong> es uno de los pilares del desarrollo moderno.  
        Gracias a los <strong>pipelines CI/CD</strong> (Integración y Despliegue Continuos), las tareas repetitivas —como pruebas, análisis de código y despliegues— se ejecutan automáticamente cada vez que hay un cambio en el repositorio.</p>

        <p>Esto garantiza que el código que llega a producción siempre haya sido <strong>probado, validado y aprobado</strong> sin depender de procesos manuales.</p>
    </div>

    <h3 class="section-title">🧩 ¿Qué es un Pipeline?</h3>
    <p>
        Un <strong>pipeline</strong> es una serie de pasos automatizados que se ejecutan en orden cada vez que hay una acción en el repositorio, por ejemplo un <code>push</code> o un <code>pull request</code>.  
        En Laravel, estos pipelines pueden incluir:
    </p>
    <ul>
        <li><strong>Instalación de dependencias:</strong> <code>composer install</code></li>
        <li><strong>Linting:</strong> comprobación de la calidad y estilo del código.</li>
        <li><strong>Pruebas unitarias:</strong> validan que las funciones del sistema operen correctamente.</li>
        <li><strong>Despliegue:</strong> si todo pasa, se actualiza automáticamente el servidor.</li>
    </ul>

    <div class="text-center my-4">
        <img src="https://docs.github.com/assets/cb-11181/images/help/actions/actions-overview.png"
             class="img-fluid rounded shadow zoom-img" alt="GitHub Actions">
        <p class="mt-3 text-muted">GitHub Actions ejecuta flujos automáticos al hacer push o pull request.</p>
    </div>

    <h3 class="section-title">🧰 Ejemplo de Pipeline con GitHub Actions</h3>
    <p>
        En Laravel, podemos crear un archivo dentro de <code>.github/workflows/laravel.yml</code>  
        para definir un pipeline que ejecute pruebas y valide el código automáticamente:
    </p>

    <pre>
name: Laravel CI

on:
  push:
    branches: [ develop, main ]
  pull_request:
    branches: [ develop, main ]

jobs:
  tests:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3

      - name: Configurar PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'

      - name: Instalar dependencias
        run: composer install

      - name: Ejecutar pruebas
        run: php artisan test
    </pre>

    <p>Este flujo se ejecutará automáticamente en cada <strong>push</strong> o <strong>pull request</strong> en las ramas principales, garantizando que el código nuevo no rompa nada del proyecto existente.</p>

    <div class="highlight my-4">
        <h5 class="text-secondary">🚦 Etapas de un Pipeline en CI/CD:</h5>
        <ul>
            <li><strong>1️⃣ Build:</strong> se instala y configura el entorno (PHP, dependencias, base de datos, etc.).</li>
            <li><strong>2️⃣ Lint:</strong> se valida la sintaxis y formato del código con herramientas como <code>phpcs</code> o <code>larastan</code>.</li>
            <li><strong>3️⃣ Test:</strong> se ejecutan pruebas unitarias y de integración con <code>php artisan test</code>.</li>
            <li><strong>4️⃣ Deploy:</strong> si todo pasa correctamente, el proyecto se despliega a producción o staging.</li>
        </ul>
    </div>

    <h3 class="section-title">🧪 Ejemplo de linting y pruebas en Laravel</h3>
    <p>Laravel cuenta con un entorno robusto para pruebas unitarias gracias a <code>PHPUnit</code> y <code>Pest</code>.  
    Además, se puede integrar con linters como <code>PHP_CodeSniffer</code> para asegurar un estilo uniforme de código.</p>

    <pre>
# Ejecutar linting
vendor/bin/phpcs --standard=PSR12 app/

# Ejecutar pruebas unitarias
php artisan test
    </pre>

    <div class="highlight my-4">
        <h5 class="text-success">💡 Beneficios de automatizar la verificación del código:</h5>
        <ul>
            <li>🔹 Asegura que cada commit cumpla los estándares de calidad.</li>
            <li>🔹 Evita errores en producción gracias a pruebas automáticas.</li>
            <li>🔹 Reduce el trabajo manual de QA y libera tiempo para tareas críticas.</li>
            <li>🔹 Garantiza consistencia entre entornos (local, test, producción).</li>
            <li>🔹 Permite detectar fallos desde etapas tempranas del desarrollo.</li>
        </ul>
    </div>

    <div class="text-center mt-5">
        <img src="https://cdn.hashnode.com/res/hashnode/image/upload/v1660222413955/ENqU2EpBz.png"
             class="img-fluid rounded shadow zoom-img" alt="CI/CD flujo completo">
        <p class="text-muted mt-2">El pipeline CI/CD automatiza desde el test hasta el deploy, garantizando entregas seguras y confiables.</p>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('roles') }}" class="btn btn-success btn-lg px-5 py-3 shadow-lg">
            ➡️ Siguiente: Roles y Responsabilidades 👥
        </a>
    </div>
</div>
@endsection


