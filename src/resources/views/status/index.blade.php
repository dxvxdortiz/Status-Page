<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Status</title>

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
            padding: 60px 0;
        }

        .header {
            margin-bottom: 32px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 32px;
            letter-spacing: -0.6px;
        }

        .header p {
            margin: 0;
            color: #a1a1aa;
            font-size: 15px;
        }

        .overall-status {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 20px 24px;
            margin-bottom: 28px;

            background: #111113;
            border: 1px solid #27272a;
            border-radius: 12px;
        }

        .status-dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #22c55e;
            flex-shrink: 0;
            box-shadow: 0 0 10px rgba(34, 197, 94, 0.35);
        }

        .overall-status strong {
            font-size: 16px;
        }

        .services {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .service {
            background: #111113;
            border: 1px solid #27272a;
            border-radius: 12px;
            padding: 22px 24px;
        }

        .service-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
        }

        .service-name {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: #fafafa;
        }

        .service-description {
            margin: 5px 0 0;
            color: #a1a1aa;
            font-size: 14px;
        }

        .service-status {
            display: flex;
            align-items: center;
            gap: 7px;

            font-size: 14px;
            font-weight: 500;
            color: #4ade80;
            white-space: nowrap;
        }

        .service-status .status-dot {
            width: 8px;
            height: 8px;
        }

        .uptime {
            margin-top: 24px;
        }

        .uptime-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 9px;
        }

        .uptime-label {
            color: #a1a1aa;
            font-size: 13px;
        }

        .uptime-value {
            font-size: 14px;
            font-weight: 600;
            color: #f4f4f5;
        }

        .uptime-bar {
            width: 100%;
            height: 8px;
            background: #27272a;
            border-radius: 999px;
            overflow: hidden;
        }

        .uptime-fill {
            height: 100%;
            background: #22c55e;
            border-radius: inherit;
        }

        .metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 20px;
        }

        .metric {
            padding: 12px 14px;
            background: #18181b;
            border: 1px solid #27272a;
            border-radius: 8px;
        }

        .metric-label {
            display: block;
            margin-bottom: 4px;
            color: #a1a1aa;
            font-size: 12px;
        }

        .metric-value {
            font-size: 14px;
            font-weight: 600;
            color: #f4f4f5;
        }

        .last-check {
            margin-top: 18px;
            color: #71717a;
            font-size: 12px;
        }

        .footer {
            margin-top: 32px;
            text-align: center;
            color: #52525b;
            font-size: 12px;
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

            .metrics {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="header">
        <h1>Status</h1>
        <p>Estado actual de los servicios</p>
    </header>

    <div class="overall-status">
        <span class="status-dot"></span>

        <strong>
            Todos los sistemas operativos
        </strong>
    </div>

    <main class="services">

        @foreach ($services as $service)

            <article class="service">

                <div class="service-header">

                    <div>
                        <h2 class="service-name">
                            {{ $service->name }}
                        </h2>

                        @if ($service->description)
                            <p class="service-description">
                                {{ $service->description }}
                            </p>
                        @endif
                    </div>

                    <div class="service-status">

                        <span class="status-dot"></span>

                        @switch($service->status)
                            @case('operational')
                                Operativo
                                @break

                            @case('degraded_performance')
                                Rendimiento degradado
                                @break

                            @case('major_outage')
                                Caída importante
                                @break

                            @default
                                Estado desconocido
                        @endswitch

                    </div>

                </div>

                <div class="uptime">

                    <div class="uptime-header">

                        <span class="uptime-label">
                            Disponibilidad · 24 horas
                        </span>

                        <span class="uptime-value">
                            {{ number_format($service->uptime(24), 2) }}%
                        </span>

                    </div>

                    <div class="uptime-bar">

                        <div
                            class="uptime-fill"
                            style="width: {{ $service->uptime(24) }}%"
                        ></div>

                    </div>

                </div>

                <div class="metrics">

                    <div class="metric">
                        <span class="metric-label">
                            24 horas
                        </span>

                        <span class="metric-value">
                            {{ number_format($service->uptime(24), 2) }}%
                        </span>
                    </div>

                    <div class="metric">
                        <span class="metric-label">
                            7 días
                        </span>

                        <span class="metric-value">
                            {{ number_format($service->uptime(168), 2) }}%
                        </span>
                    </div>

                    <div class="metric">
                        <span class="metric-label">
                            30 días
                        </span>

                        <span class="metric-value">
                            {{ number_format($service->uptime(720), 2) }}%
                        </span>
                    </div>

                </div>

                <div class="last-check">

                    Última comprobación:
                    {{ $service->last_checked_at?->diffForHumans() ?? 'Nunca' }}

                </div>

            </article>

        @endforeach

    </main>

    <footer class="footer">
        Status
    </footer>

</div>

</body>
</html>