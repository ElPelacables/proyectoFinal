<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $task->nombre }} — Recordery</title>
    <style>
        :root {
            --blue: #539ce8;
            --blue-hover: #3f88d6;
            --navy: #1a1060;
            --muted: #64748b;
            --line: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: var(--navy);
            background: linear-gradient(135deg, #b4dbf5 0%, #cfe8fa 55%, #b2d9f4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .detail-card {
            width: 100%;
            max-width: 540px;
            background: #ffffff;
            border-radius: 24px;
            padding: 2.35rem 2.25rem;
            box-shadow: 0 16px 40px rgba(26, 16, 96, 0.12);
        }

        .header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.35rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .brand-logo {
            width: 24px;
            height: 24px;
            background: #0f172a;
            border-radius: 7px;
            display: inline-block;
        }

        .brand-name {
            font-size: 1rem;
            font-weight: 700;
            color: var(--navy);
        }

        .back-link {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--muted);
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--navy);
        }

        .badge {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 0.32rem 0.8rem;
            border-radius: 999px;
            background: #eff6ff;
            color: #2563eb;
            margin-bottom: 0.75rem;
        }

        h1 {
            font-size: 1.65rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.85rem;
            line-height: 1.25;
        }

        .section-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 0.4rem;
        }

        .desc {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #475569;
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 1rem 1.1rem;
            margin-bottom: 1.35rem;
        }

        .dates-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.85rem;
        }

        .date-item {
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 0.9rem 1rem;
        }

        .date-item span {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 0.25rem;
        }

        .date-item strong {
            font-size: 0.98rem;
            color: #0f172a;
        }

        .actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn {
            flex: 1;
            padding: 0.8rem 1rem;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: inherit;
            text-align: center;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn:active {
            transform: scale(0.99);
        }

        .btn-primary {
            background: var(--blue);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(83, 156, 232, 0.35);
        }

        .btn-primary:hover {
            background: var(--blue-hover);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        @media (max-width: 520px) {
            .dates-box {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="detail-card">
        <div class="header-row">
            <div class="brand">
                <span class="brand-logo"></span>
                <span class="brand-name">Recordery</span>
            </div>
            <a href="{{ route('tasks.index') }}" class="back-link">← Volver al calendario</a>
        </div>

        <span class="badge">● {{ $task->estado }}</span>
        <h1>{{ $task->nombre }}</h1>

        <span class="section-label">Descripción</span>
        <p class="desc">{{ $task->descripcion ?: 'Sin descripción adicional.' }}</p>

        <div class="dates-box">
            <div class="date-item">
                <span>Fecha de inicio</span>
                <strong>{{ $task->fecha_inicio->format('d/m/Y') }}</strong>
            </div>
            <div class="date-item">
                <span>Fecha de fin</span>
                <strong>{{ $task->fecha_fin->format('d/m/Y') }}</strong>
            </div>
        </div>

        <div class="actions">
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Volver</a>
            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">Editar Tarea</a>
        </div>
    </main>

    <script>
        (function () {
            const TIEMPO_INACTIVIDAD_MS = 60 * 1000;
            let temporizador;

            function cerrarSesionPorInactividad() {
                const f = document.createElement('form');
                f.method = 'POST';
                f.action = "{{ route('logout') }}";
                const token = document.createElement('input');
                token.type = 'hidden';
                token.name = '_token';
                token.value = "{{ csrf_token() }}";
                f.appendChild(token);
                document.body.appendChild(f);
                f.submit();
            }

            function reiniciarTemporizador() {
                clearTimeout(temporizador);
                temporizador = setTimeout(cerrarSesionPorInactividad, TIEMPO_INACTIVIDAD_MS);
            }

            ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(function (evento) {
                document.addEventListener(evento, reiniciarTemporizador, true);
            });

            reiniciarTemporizador();
        })();
    </script>
</body>
</html>