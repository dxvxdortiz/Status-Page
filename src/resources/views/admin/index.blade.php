<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DXVXD Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px;
            background: #f6f7f9;
            color: #1f2937;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
        }

        h1 {
            margin-top: 0;
        }

        .muted {
            color: #6b7280;
        }

        .services {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 24px;
        }

        .service {
            padding: 18px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .service-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .service-name {
            margin: 0;
            font-size: 17px;
        }

        .service-url {
            margin-top: 5px;
            color: #6b7280;
            font-size: 13px;
        }

        .status {
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .status.enabled {
            background: #dcfce7;
            color: #166534;
        }

        .status.disabled {
            background: #f3f4f6;
            color: #6b7280;
        }

        .logout {
            margin-top: 28px;
        }

        button {
            padding: 9px 14px;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>DXVXD Admin</h1>

        <p class="muted">
            Bienvenido, {{ auth()->user()->name }}
        </p>

        <h2>Servicios</h2>

        <div class="services">

            @foreach ($services as $service)

                <div class="service">

                    <div class="service-header">

                        <div>
                            <h3 class="service-name">
                                {{ $service->name }}
                            </h3>

                            <div class="service-url">
                                {{ $service->url ?? 'Sin URL' }}
                            </div>
                        </div>

                        @if ($service->enabled)
                            <span class="status enabled">
                                Activo
                            </span>
                        @else
                            <span class="status disabled">
                                Desactivado
                            </span>
                        @endif
                        <form method="POST" action="{{ route('admin.services.toggle', $service) }}">
    @csrf
    @method('PATCH')

    <button type="submit">
        {{ $service->enabled ? 'Desactivar' : 'Activar' }}
    </button>
</form>

                    </div>

                </div>

            @endforeach

        </div>

        <div class="logout">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit">
                    Cerrar sesión
                </button>
            </form>

        </div>

    </div>

</div>

</body>
</html>