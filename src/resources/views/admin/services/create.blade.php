<!DOCTYPE html>

<html lang="es"> <head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>DXVXD · Añadir servicio</title>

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
        width: min(700px, calc(100% - 32px));
        margin: 0 auto;
        padding: 50px 0;
    }

    .card {
        background: #111113;
        border: 1px solid #27272a;
        border-radius: 12px;
        padding: 28px;
    }

    h1 {
        margin: 0 0 8px;
        font-size: 28px;
    }

    .description {
        margin: 0 0 28px;
        color: #a1a1aa;
        font-size: 14px;
    }

    .field {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 600;
    }

    input,
    textarea {
        width: 100%;
        padding: 11px 12px;

        background: #18181b;
        border: 1px solid #3f3f46;
        border-radius: 8px;

        color: #f4f4f5;
        font-family: inherit;
        font-size: 14px;

        outline: none;
    }

    input:focus,
    textarea:focus {
        border-color: #71717a;
    }

    textarea {
        min-height: 100px;
        resize: vertical;
    }

    .help {
        margin-top: 6px;
        color: #71717a;
        font-size: 12px;
    }

    .actions {
        display: flex;
        gap: 10px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #27272a;
    }

    button,
    .button {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        padding: 10px 15px;

        border: 1px solid #3f3f46;
        border-radius: 8px;

        background: #27272a;
        color: #f4f4f5;

        cursor: pointer;
        text-decoration: none;

        font-size: 14px;
        font-family: inherit;
    }

    button.primary {
        background: #f4f4f5;
        color: #09090b;
        border-color: #f4f4f5;
        font-weight: 600;
    }

    button:hover,
    .button:hover {
        opacity: 0.9;
    }

    .error {
        margin-bottom: 20px;
        padding: 12px 14px;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        border-radius: 8px;
        color: #fca5a5;
        font-size: 13px;
    }

    @media (max-width: 600px) {
        .actions {
            flex-direction: column;
        }

        button,
        .button {
            width: 100%;
        }
    }
</style>

</head>

<body>

<div class="container">

<div class="card">

    <h1>Añadir servicio</h1>

    <p class="description">
        Añade una nueva página web para comprobar automáticamente su disponibilidad.
    </p>

    @if ($errors->any())
        <div class="error">
            <strong>Hay algunos errores:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.services.store') }}">
        @csrf

        <div class="field">

            <label for="name">
                Nombre
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Mi página web"
                required
            >

        </div>

        <div class="field">

            <label for="url">
                URL
            </label>

            <input
                type="url"
                id="url"
                name="url"
                value="{{ old('url') }}"
                placeholder="https://ejemplo.com"
                required
            >

            <div class="help">
                La aplicación realizará comprobaciones HTTP sobre esta URL.
            </div>

        </div>

        <div class="field">

            <label for="description">
                Descripción
            </label>

            <textarea
                id="description"
                name="description"
                placeholder="Descripción del servicio"
            >{{ old('description') }}</textarea>

        </div>

        <div class="actions">

            <a
                href="{{ route('admin') }}"
                class="button"
            >
                Cancelar
            </a>

            <button
                type="submit"
                class="primary"
            >
                Añadir servicio
            </button>

        </div>

    </form>

</div>

</div>

</body> </html>