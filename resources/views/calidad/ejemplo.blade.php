@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="text-info">🧪 Ejemplo completo de flujo QA + CI/CD en Laravel</h2>

    <p>Este ejemplo simula un flujo profesional:</p>
    <ol>
        <li>Desarrollador crea una rama <code>feature/test-calidad</code>.</li>
        <li>Sube cambios y se activa un pipeline con <strong>GitHub Actions</strong>.</li>
        <li>Se ejecutan <code>php artisan test</code> y <code>php artisan lint</code>.</li>
        <li>Si pasa todo, se hace merge a <code>develop</code>.</li>
        <li>QA revisa, y si aprueba, se fusiona con <code>main</code> para desplegar.</li>
    </ol>

    <div class="text-center my-3">
        <img src="https://cdn.hashnode.com/res/hashnode/image/upload/v1660222413955/ENqU2EpBz.png" class="img-fluid rounded shadow">
        <p class="mt-2">Flujo de calidad y despliegue continuo en acción.</p>
    </div>

    <h3>👥 Roles y responsabilidades</h3>
    <ul>
        <li><strong>Desarrollador:</strong> escribe código y pruebas.</li>
        <li><strong>QA:</strong> revisa calidad, cobertura y validaciones.</li>
        <li><strong>DevOps:</strong> mantiene el pipeline y despliegues seguros.</li>
    </ul>

    <div class="alert alert-success mt-4">
        🎉 Resultado: código limpio, probado y desplegado automáticamente sin errores humanos.
    </div>

    <a href="{{ route('inicio') }}" class="btn btn-primary mt-3">⬅️ Volver al inicio</a>
</div>
@endsection
