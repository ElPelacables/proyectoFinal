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

        .card {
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
            gap: 0.75rem;
            margin-bottom: 1.25rem;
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

        .badges {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 0.75rem;
        }

        .status-badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            background: #eff6ff;
            color: #2563eb;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
        }

        .priority-badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            background: #fee2e2;
            color: #b91c1c;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
        }

        h1 {
            font-size: 1.65rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 1rem;
        }

        .section-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: var(--muted);
            text-transform: uppercase;
            margin-bottom: 0.4rem;
        }

        .desc-box {
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 0.9rem 1rem;
            font-size: 0.92rem;
            color: #334155;
            margin-bottom: 1.15rem;
            min-height: 52px;
        }

        .dates-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.85rem;
            margin-bottom: 1.5rem;
        }

        .date-box {
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 0.85rem 1rem;
        }

        .date-box span {
            display: block;
            font-size: 0.78rem;
            color: var(--muted);
            margin-bottom: 0.25rem;
        }

        .date-box strong {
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
            text-align: center;
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .btn-primary {
            background: var(--blue);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(83, 156, 232, 0.35);
        }

        .btn-primary:hover {
            background: var(--blue-hover);
        }

        /* PALETA ACCESIBLE DE ALTO CONTRASTE PARA DALTONISMO (OKABE-ITO) */
        body.modo-daltonismo {
            background: #f4f1ea !important;
            color: #111111 !important;
        }
        body.modo-daltonismo .card {
            border: 2px solid #111111 !important;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.14) !important;
        }
        body.modo-daltonismo .brand-logo {
            background: #004488 !important;
        }
        body.modo-daltonismo #daltonismo-btn {
            background: #ffdd57 !important;
            color: #111111 !important;
            border: 2px solid #111111 !important;
        }
        body.modo-daltonismo .status-badge {
            background: #004488 !important;
            color: #ffffff !important;
        }
        body.modo-daltonismo .priority-badge {
            background: #d55e00 !important;
            color: #ffffff !important;
        }
        body.modo-daltonismo .desc-box,
        body.modo-daltonismo .date-box {
            background: #ffffff !important;
            border: 2px solid #004488 !important;
        }
        body.modo-daltonismo .btn-primary {
            background: #004488 !important;
            color: #ffffff !important;
            box-shadow: none !important;
        }
        body.modo-daltonismo .btn-secondary {
            border: 1px solid #111111 !important;
            color: #111111 !important;
        }
    </style>
</head>
<body>
    <script>
        if (localStorage.getItem('memento_daltonismo') === '1') {
            document.body.classList.add('modo-daltonismo');
        }
    </script>

    <main class="card">
        <div class="header-row">
            <button type="button" id="daltonismo-btn" title="Alternar modo daltonismo"
                    style="display:inline-flex; align-items:center; gap:6px; background:#004488; color:#fff; border:none; padding:.45rem .8rem; border-radius:10px; cursor:pointer; font-weight:600; font-size:.8rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <span id="daltonismo-label">Modo Daltonismo</span>
            </button>

            <div class="brand">
                <span class="brand-logo"></span>
                <span class="brand-name">Recordery</span>
            </div>

            <a href="{{ route('tasks.index') }}" class="back-link">← Volver al calendario</a>
        </div>

        <div class="badges">
            <span class="status-badge">● {{ $task->estado }}</span>
            @if($task->prioritario)
                <span class="priority-badge">🔥 PRIORITARIO</span>
            @endif
        </div>

        <h1>{{ $task->nombre }}</h1>

        <div class="section-label">Descripción</div>
        <div class="desc-box">
            {{ $task->descripcion ?: 'Sin descripción adicional.' }}
        </div>

        <div class="dates-grid">
            <div class="date-box">
                <span>Fecha de inicio</span>
                <strong>{{ $task->fecha_inicio->format('d/m/Y') }}</strong>
            </div>
            <div class="date-box">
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
            const btn = document.getElementById('daltonismo-btn');
            const label = document.getElementById('daltonismo-label');
            const CLAVE = 'memento_daltonismo';

            function actualizarTexto() {
                const activo = document.body.classList.contains('modo-daltonismo');
                if (label) {
                    label.textContent = activo ? 'Daltonismo: ON' : 'Modo Daltonismo';
                }
            }

            actualizarTexto();

            if (btn) {
                btn.addEventListener('click', function () {
                    const nuevo = !document.body.classList.contains('modo-daltonismo');
                    localStorage.setItem(CLAVE, nuevo ? '1' : '0');
                    document.body.classList.toggle('modo-daltonismo', nuevo);
                    actualizarTexto();
                });
            }
        })();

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