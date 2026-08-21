<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DXVXD Status</title>
</head>

<body>

    <h1>DXVXD STATUS</h1>

    <p>All Systems Operational</p>

    @foreach ($services as $service)

        <hr>

        <h2>{{ $service->name }}</h2>

        <p>{{ $service->description }}</p>

        <p>
            Status:
            <strong>{{ $service->status }}</strong>
        </p>

        <p>
            Uptime 24h:
            {{ $service->uptime(24) }}%
        </p>

        <p>
            Uptime 7d:
            {{ $service->uptime(24 * 7) }}%
        </p>

        <p>
            Uptime 30d:
            {{ $service->uptime(24 * 30) }}%
        </p>

        <p>
            Last check:
            {{ $service->last_checked_at?->diffForHumans() ?? 'Never' }}
        </p>

    @endforeach

</body>
</html>