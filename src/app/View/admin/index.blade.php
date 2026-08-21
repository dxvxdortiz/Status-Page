<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DXVXD Admin</title>
</head>

<body>

    <h1>DXVXD Admin</h1>

    <p>Bienvenido, {{ auth()->user()->name }}</p>

    <p>
        Panel de administración funcionando correctamente.
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit">
            Cerrar sesión
        </button>
    </form>

</body>
</html>