<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'DXVXD Status')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fa;
            color: #1f2937;
        }

        .container {
            width: min(900px, calc(100% - 32px));
            margin: 0 auto;
        }

        header {
            padding: 40px 0 20px;
        }

        header h1 {
            margin: 0;
            font-size: 28px;
        }

        main {
            padding-bottom: 60px;
        }
                .overall-status {
            display: flex;
            align-items: center;
            gap: 20px;

            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;

            padding: 24px;
            margin-bottom: 32px;
        }

        .status-icon {
            font-size: 28px;
        }

        .overall-status h2 {
            margin: 0 0 6px;
        }

        .overall-status p {
            margin: 0;
            color: #6b7280;
        }

        .services h2 {
            margin-bottom: 12px;
        }

        .service {
            display: flex;
            justify-content: space-between;
            align-items: center;

            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;

            padding: 20px;
            margin-bottom: 12px;
        }

        .service h3 {
            margin: 0 0 5px;
        }

        .service p {
            margin: 0;
            color: #6b7280;
        }

        .service-status {
            font-weight: 600;
            white-space: nowrap;
        }
    </style>
</head>

<body>

<header>
    <div class="container">
        <h1>DXVXD STATUS</h1>
    </div>
</header>

<main>
    @yield('content')
</main>

</body>
</html>