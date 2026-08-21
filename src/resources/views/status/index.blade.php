<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DXVXD Status</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f6f7f9;
            color: #1f2937;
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
            letter-spacing: -0.5px;
        }

        .header p {
            margin: 0;
            color: #6b7280;
            font-size: 15px;
        }

        .overall-status {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 20px 24px;
            margin-bottom: 28px;

            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .status-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #22c55e;
            flex-shrink: 0;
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
            background: #ffffff;
            border: 1px solid #e5e7eb;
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
        }

        .service-description {
            margin: 5px 0 0;
            color: #6b7280;
            font-size: 14px;
        }

        .service-status {
            display: flex;
            align-items: center;
            gap: 7px;

            font-size: 14px;
            font-weight: 500;
            color: #15803d;
            white-space: nowrap;
        }

        .service-status .status-dot {
            width: 9px;
            height: 9px;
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
            color: #6b7280;
            font-size: 13px;
        }

        .uptime-value {
    font-size: 14px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

        .uptime-bar {
    width: 100%;
    height: 12px;
    background: #eef0f2;
    border-radius: 999px;
    overflow: hidden;
    position: relative;
}

.uptime-fill {
    height: 100%;
    border-radius: inherit;
    transition: width 0.4s ease;
}

.uptime-fill.operational {
    background: #22c55e;
}

.uptime-fill.degraded_performance {
    background: #f59e0b;
}

.uptime-fill.major_outage {
    background: #ef4444;
}

        .metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 20px;
        }

        .metric {
            padding: 12px 14px;
            background: #f9fafb;
            border: 1px solid #f0f1f3;
            border-radius: 8px;
        }

        .metric-label {
            display: block;
            margin-bottom: 4px;
            color: #6b7280;
            font-size: 12px;
        }

        .metric-value {
            font-size: 14px;
            font-weight: 600;
        }

        .last-check {
            margin-top: 18px;
            color: #9ca3af;
            font-size: 12px;
        }

        .footer {
            margin-top: 32px;
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
        }
        .incidents {
    margin-top: 32px;
}

.section-title {
    margin: 0 0 14px;
    font-size: 18px;
    font-weight: 600;
}

.incident-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.incident {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 18px 20px;
}

.incident-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

.incident-service {
    font-size: 15px;
    font-weight: 600;
}

.incident-status {
    font-size: 13px;
    font-weight: 600;
}

.incident-status.investigating {
    color: #dc2626;
}

.incident-status.resolved {
    color: #15803d;
}

.incident-title {
    margin: 6px 0 0;
    font-size: 14px;
    color: #374151;
}

.incident-description {
    margin: 6px 0 0;
    color: #6b7280;
    font-size: 13px;
}

.incident-time {
    margin-top: 12px;
    color: #9ca3af;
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
        <h1>DXVXD Status</h1>
        <p>Current status of DXVXD services</p>
    </header>

    <div class="overall-status">
        <span class="status-dot"></span>

        <strong>
            All Systems Operational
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

                        {{ ucfirst(str_replace('_', ' ', $service->status)) }}
                    </div>

                </div>


                <div class="uptime">

                    <div class="uptime-header">
                        <span class="uptime-label">
                            Uptime · 24 hours
                        </span>

                        <span class="uptime-value">
                            {{ number_format($service->uptime(24), 2) }}%
                        </span>
                    </div>

                    <div class="uptime-bar">
    <div
        class="uptime-fill {{ $service->status }}"
        style="width: {{ $service->uptime(24) }}%"
    ></div>
</div>

                </div>


                <div class="metrics">

                    <div class="metric">
                        <span class="metric-label">
                            24 hours
                        </span>

                        <span class="metric-value">
                            {{ number_format($service->uptime(24), 2) }}%
                        </span>
                    </div>

                    <div class="metric">
                        <span class="metric-label">
                            7 days
                        </span>

                        <span class="metric-value">
                            {{ number_format($service->uptime(168), 2) }}%
                        </span>
                    </div>

                    <div class="metric">
                        <span class="metric-label">
                            30 days
                        </span>

                        <span class="metric-value">
                            {{ number_format($service->uptime(720), 2) }}%
                        </span>
                    </div>

                </div>


                <div class="last-check">

                    Last checked:
                    {{ $service->last_checked_at?->diffForHumans() ?? 'Never' }}

                </div>

            </article>

        @endforeach

    </main>
        <section class="incidents">

        <h2 class="section-title">
            Past Incidents
        </h2>

        @if ($incidents->isEmpty())

            <div class="incident">
                <span class="incident-service">
                    ✓ No incidents reported
                </span>
            </div>

        @else

            <div class="incident-list">

                @foreach ($incidents as $incident)

                    <article class="incident">

                        <div class="incident-header">

                            <span class="incident-service">
                                {{ $incident->service->name }}
                            </span>

                            <span class="incident-status {{ $incident->status }}">
                                {{ ucfirst($incident->status) }}
                            </span>

                        </div>

                        <div class="incident-title">
                            {{ $incident->title }}
                        </div>

                        @if ($incident->description)

                            <div class="incident-description">
                                {{ $incident->description }}
                            </div>

                        @endif

                        <div class="incident-time">

                            Started:
                            {{ $incident->started_at->format('d/m/Y H:i') }}

                            @if ($incident->resolved_at)

                                · Resolved:
                                {{ $incident->resolved_at->format('d/m/Y H:i') }}

                            @else

                                · Still ongoing

                            @endif

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

    </section>
    <footer class="footer">
        DXVXD Status
    </footer>

</div>

</body>
</html>