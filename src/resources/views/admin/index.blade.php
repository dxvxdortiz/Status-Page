<!DOCTYPE html>

<html lang="es"> <head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Administración</title>

<style>
    * {
        box-sizing: border-box;
    }

    :root {
        color-scheme: dark;
    }

    body {
        margin: 0;
        background: #09090b;
        color: #f4f4f5;
        font-family:
            Inter,
            -apple-system,
            BlinkMacSystemFont,
            "Segoe UI",
            sans-serif;
    }

    .container {
        width: min(900px, calc(100% - 32px));
        margin: 0 auto;
        padding: 50px 0;
    }

    .header {
        margin-bottom: 28px;
    }

    .header h1 {
        margin: 0 0 8px;
        font-size: 30px;
        letter-spacing: -0.5px;
    }

    .header p {
        margin: 0;
        color: #a1a1aa;
        font-size: 14px;
    }

    .card {
        background: #111113;
        border: 1px solid #27272a;
        border-radius: 12px;
        padding: 24px;
    }

    .section-title {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .section-description {
        margin: 6px 0 0;
        color: #71717a;
        font-size: 13px;
    }

    .services {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 24px;
    }

    .service {
        padding: 18px;
        background: #18181b;
        border: 1px solid #27272a;
        border-radius: 10px;
    }

    .service-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
    }

    .service-info {
        min-width: 0;
    }

    .service-name {
        margin: 0;
        font-size: 17px;
        font-weight: 600;
    }

    .service-url {
        margin-top: 6px;
        color: #71717a;
        font-size: 13px;
        word-break: break-all;
    }

    .service-status {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .status {
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .status.enabled {
        background: rgba(34, 197, 94, 0.12);
        color: #4ade80;
    }

    .status.disabled {
        background: #27272a;
        color: #a1a1aa;
    }

    .service-actions {
        display: flex;
        gap: 8px;
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #27272a;
    }

    button,
    .button {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        padding: 9px 14px;

        border: 1px solid #3f3f46;
        border-radius: 8px;

        background: #27272a;
        color: #f4f4f5;

        cursor: pointer;
        text-decoration: none;

        font-size: 13px;
        font-family: inherit;

        transition:
            background 0.15s ease,
            border-color 0.15s ease;
    }

    button:hover,
    .button:hover {
        background: #3f3f46;
        border-color: #52525b;
    }

    .button.primary {
        background: #f4f4f5;
        border-color: #f4f4f5;
        color: #09090b;
        font-weight: 600;
    }

    .button.primary:hover {
        background: #e4e4e7;
        border-color: #e4e4e7;
    }

    .button.secondary {
        background: transparent;
        border-color: #27272a;
        color: #a1a1aa;
    }

    .button.danger {
        color: #f87171;
    }

    .add-service {
        margin-top: 24px;
        padding: 20px;

        border: 1px dashed #3f3f46;
        border-radius: 10px;

        background: rgba(24, 24, 27, 0.5);
    }

    .add-service-title {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
    }

    .add-service-description {
        margin: 5px 0 16px;
        color: #71717a;
        font-size: 13px;
    }

    .bottom-actions {
        display: flex;
        gap: 10px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #27272a;
    }

    .empty {
        padding: 30px;
        text-align: center;
        color: #71717a;
        border: 1px dashed #3f3f46;
        border-radius: 10px;
    }

    @media (max-width: 600px) {
        .container {
            padding: 32px 0;
        }

        .header h1 {
            font-size: 27px;
        }

        .service-header {
            flex-direction: column;
            gap: 12px;
        }

        .service-status {
            align-self: flex-start;
        }

        .service-actions {
            flex-wrap: wrap;
        }

        .bottom-actions {
            flex-direction: column;
        }

        .button,
        button {
            width: 100%;
        }
        .button.danger {
    background: #3f1515;
    color: #fca5a5;
    border: 1px solid #7f1d1d;
        }

        .button.danger:hover {
            background: #5f1d1d;
        }
    }
</style>

</head>

<body>

<div class="container">

<header class="header">
    <h1>Administración</h1>
</header>

<div class="card">

    <p class="section-description">
        Sesión iniciada como {{ auth()->user()->name }}
    </p>

    <br>

    <h2 class="section-title">
        Servicios
    </h2>

    <div class="services">

        @forelse ($services as $service)

            <div class="service">

                <div class="service-header">

                    <div class="service-info">

                        <h3 class="service-name">
                            {{ $service->name }}
                        </h3>

                        <div class="service-url">
                            {{ $service->url ?? 'Sin URL configurada' }}
                        </div>

                    </div>

                    <div class="service-status">

                        @if ($service->enabled)

                            <span class="status enabled">
                                ● Activo
                            </span>

                        @else

                            <span class="status disabled">
                                ● Desactivado
                            </span>

                        @endif

                    </div>

                </div>

                <div class="service-actions">

                    <form
                        method="POST"
                        action="{{ route('admin.services.toggle', $service) }}"
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit">
                            {{ $service->enabled ? 'Desactivar' : 'Activar' }}
                        </button>

                    </form>
                    
                    <form
                    method="POST"
                    action="{{ route('admin.services.destroy', $service) }}"
                    onsubmit="return confirm('¿Seguro que quieres eliminar este servicio? Esta acción no se puede deshacer.')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="button danger">
                        Eliminar
                    </button>
                </form>

                </div>

            </div>

        @empty

            <div class="empty">
                No hay servicios configurados.
            </div>

        @endforelse

    </div>

    <div class="add-service">

        <h3 class="add-service-title">
            Añadir servicio
        </h3>

        <p class="add-service-description">
            Añade una nueva página web para comprobar su disponibilidad.
        </p>

        <a href="{{ route('admin.services.create') }}" class="button primary">
            Añadir nuevo servicio
        </a>

    </div>

    <div class="bottom-actions">

        <a href="{{ url('/') }}" class="button secondary">
            ← Volver al estado
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit">
                Cerrar sesión
            </button>
        </form>

    </div>

</div>

</div>

</body> </html>