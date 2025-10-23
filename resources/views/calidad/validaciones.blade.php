@extends('layouts.app')

@section('content')
<style>
    .fade-in { animation: fadeIn 1.2s ease-in-out; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .highlight {
        background-color: #fff9e6;
        border-left: 5px solid #ffc107;
        padding: 20px 25px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    pre {
        background-color: #1e1e1e;
        color: #f8f8f2;
        border-radius: 10px;
        padding: 15px;
        overflow-x: auto;
    }

    .step-box {
        background: #ffffff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: all 0.3s;
    }

    .step-box:hover {
        background: #fff4c3;
        transform: translateY(-3px);
    }

    .zoom-img { transition: transform 0.4s ease-in-out; }
    .zoom-img:hover { transform: scale(1.07); }

    .section-divider {
        border-top: 3px solid #ffc107;
        width: 80%;
        margin: 50px auto;
    }

    .note {
        font-style: italic;
        color: #6c757d;
    }
</style>

<div class="container py-5 fade-in">
    <h1 class="text-center mb-4 text-warning fw-bold">
        🧠 Validaciones Automáticas: Linting, Tests y Despliegues Seguros
    </h1>

    <p class="lead text-center text-muted mb-5">
        En los entornos CI/CD de Laravel, la calidad no se deja al azar.  
        Se aplican verificaciones automáticas antes de cada fusión o despliegue, garantizando que el código sea limpio, probado y estable.
    </p>

    <div class="section-divider"></div>

    <!-- 🔹 LINTING -->
    <div class="highlight my-4">
        <h3 class="text-warning fw-bold">🧹 1. Linting – Limpieza y Estilo del Código</h3>
        <p>
            El <strong>linting</strong> analiza tu código en busca de errores de sintaxis y estilo.  
            En Laravel se utiliza <strong>Laravel Pint</strong> o <strong>PHP_CodeSniffer</strong> para mantener estándares
            como <code>PSR-12</code>.
        </p>

        <div class="step-box mt-3">
            <pre>
# 📦 Instalar Laravel Pint (formateador oficial)
composer require laravel/pint --dev

# 🧹 Ejecutar Pint para corregir estilo
vendor/bin/pint

# 🔍 Analizar el código con PSR-12 (usando PHP_CodeSniffer)
vendor/bin/phpcs --standard=PSR12 app/
            </pre>
            <p class="note mt-2">💡 Estos comandos garantizan que todo el equipo mantenga un estilo uniforme y sin errores visuales o de formato.</p>
        </div>

        <div class="text-center my-4">
            <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg"
                class="img-fluid zoom-img" alt="Laravel Pint" width="200">
            <p class="text-muted mt-2">Laravel Pint – herramienta oficial para formatear código automáticamente.</p>
        </div>
    </div>

    <div class="section-divider"></div>

    <!-- 🔹 TESTING -->
    <div class="highlight my-4">
        <h3 class="text-warning fw-bold">🧪 2. Pruebas Unitarias e Integración</h3>
        <p>
            Las <strong>pruebas automatizadas</strong> validan que cada módulo de tu aplicación funcione correctamente.  
            Laravel incluye <strong>PHPUnit</strong> y comandos listos para crear tests en segundos.
        </p>

        <div class="step-box mt-3">
            <pre>
# 🧰 Crear una prueba para verificar usuarios
php artisan make:test UsuarioTest

# ▶️ Ejecutar todas las pruebas
php artisan test
            </pre>

            <p class="note">💡 Cada vez que subas código (push o pull request), el pipeline ejecuta automáticamente estas pruebas antes de aprobar el merge.</p>
        </div>

        <div class="step-box mt-4">
            <h5 class="text-warning">📘 Ejemplo de prueba real:</h5>
            <pre>
use Tests\TestCase;

class UsuarioTest extends TestCase
{
    public function test_crear_usuario()
    {
        $response = $this->post('/api/usuarios', [
            'nombre' => 'Jesús',
            'email' => 'jesus@example.com',
            'password' => '12345678',
        ]);

        // ✅ Verifica que la creación sea exitosa (HTTP 201)
        $response->assertStatus(201);
    }
}
            </pre>
            <p class="note">✔️ Si esta prueba pasa, Laravel confirma que el endpoint para crear usuarios funciona correctamente.</p>
        </div>

        <div class="text-center my-4">
            <img src="https://raw.githubusercontent.com/laravel/docs/11.x/art/testing-example.png"
                class="img-fluid rounded shadow zoom-img" width="600" alt="Laravel testing">
            <p class="text-muted mt-2">Ejemplo visual de pruebas unitarias ejecutadas en CI/CD</p>
        </div>
    </div>

    <div class="section-divider"></div>

    <!-- 🔹 DEPLOYS SEGUROS -->
    <div class="highlight my-4">
        <h3 class="text-warning fw-bold">🚀 3. Despliegues Seguros y Automatizados</h3>
        <p>
            Una vez que las pruebas y validaciones son exitosas, el pipeline puede desplegar automáticamente en producción o staging.
            Esto elimina errores humanos y garantiza versiones estables del sistema.
        </p>

        <div class="step-box mt-3">
            <pre>
# ⚙️ Ejemplo en GitHub Actions
name: Deploy Laravel

on:
  push:
    branches: [ "main" ]  # Solo despliega al actualizar la rama principal

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      # 1️⃣ Descarga el código del repositorio
      - uses: actions/checkout@v3
      
      # 2️⃣ Configura PHP
      - name: Configurar PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
      
      # 3️⃣ Instala dependencias optimizadas
      - name: Instalar dependencias
        run: composer install --no-dev --optimize-autoloader
      
      # 4️⃣ Ejecuta pruebas antes del despliegue
      - name: Ejecutar pruebas
        run: php artisan test
      
      # 5️⃣ Desplegar en servidor
        run: |
          php artisan migrate --force
          php artisan cache:clear
          php artisan config:cache
            </pre>
            <p class="note">🔐 Este flujo asegura que el despliegue solo ocurra si el código pasa todas las validaciones.</p>
        </div>

        <div class="text-center my-4">
            <img src="https://github.githubassets.com/images/modules/logos_page/GitHub-Mark.png"
                class="img-fluid rounded shadow zoom-img" width="120" alt="GitHub Actions">
            <p class="text-muted mt-2">Pipeline CI/CD ejecutando pasos de validación y despliegue automatizado.</p>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('roles') }}" class="btn btn-warning btn-lg shadow-lg px-5 py-3">
            ⬅️ Volver a Roles y Responsabilidades
        </a>
    </div>
</div>
@endsection
