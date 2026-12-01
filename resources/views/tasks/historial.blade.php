<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Actividad — Memento</title>
    <style>
        :root {
            --blue: #539ce8;
            --navy: #1a1060;
            --muted: #64748b;
            --line: #e2e8f0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: var(--navy);
            background: linear-gradient(135deg, #b4dbf5 0%, #cfe8fa 55%, #b2d9f4 100%);
            min-height: 100vh;
            padding: 2rem 1.5rem;
        }
        .container {
            max-width: 780px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 24px;
            padding: 2.25rem;
            box-shadow: 0 16px 40px rgba(26, 16, 96, 0.12);
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .brand { display: flex; align-items: center; gap: 10px; }
        .brand-logo { width: 28px; height: 28px; background: #0f172a; border-radius: 8px; display: inline-block; }
        .brand-name { font-size: 1.15rem; font-weight: 700; color: var(--navy); }
        .back-btn {
            background: #f1f5f9;
            color: #0f172a;
            padding: 0.55rem 1rem;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
        }
        .back-btn:hover { background: #e2e8f0; }
        h1 { font-size: 1.55rem; color: #0f172a; margin-bottom: 0.25rem; }
        .subtitle { font-size: 0.9rem; color: var(--muted); margin-bottom: 1.5rem; }
        .timeline { display: flex; flex-direction: column; gap: 0.85rem; }
        .item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.15rem;
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 14px;
        }
        .item-left { display: flex; align-items: center; gap: 0.85rem; }
        .badge {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
            white-space: nowrap;
        }
        .badge-creacion { background: #dcfce7; color: #166534; }
        .badge-actualizacion { background: #e0f2fe; color: #0369a1; }
        .badge-eliminacion { background: #fee2e2; color: #b91c1c; }
        .detail { font-size: 0.92rem; color: #1e293b; font-weight: 500; }
        .time { font-size: 0.8rem; color: var(--muted); white-space: nowrap; }
        .empty { text-align: center; padding: 2.5rem 1rem; color: var(--muted); font-size: 0.95rem; }

        /* PALETA ACCESIBLE DE ALTO CONTRASTE PARA DALTONISMO (OKABE-ITO) */
        body.modo-daltonismo {
            background: #f4f1ea !important;
            color: #111111 !important;
        }
        body.modo-daltonismo .container {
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
        body.modo-daltonismo .back-btn {
            border: 1px solid #111111 !important;
            color: #111111 !important;
        }
        body.modo-daltonismo .item {
            background: #ffffff !important;
            border: 2px solid #004488 !important;
        }
        body.modo-daltonismo .badge-creacion {
            background: #004488 !important;
            color: #ffffff !important;
        }
        body.modo-daltonismo .badge-actualizacion {
            background: #ffdd57 !important;
            color: #111111 !important;
            border: 1px solid #111111 !important;
        }
        body.modo-daltonismo .badge-eliminacion {
            background: #d55e00 !important;
            color: #ffffff !important;
        }
    </style>
</head>
<body>
    <script>
        if (localStorage.getItem('memento_daltonismo') === '1') {
            document.body.classList.add('modo-daltonismo');
        }
    </script>

    <main class="container">
        <div class="top-bar">
            <div class="brand">
                <span class="brand-logo"></span>
                <span class="brand-name">Recordery</span>
            </div>

            <div style="display:flex; align-items:center; gap:10px;">
                <button type="button" id="daltonismo-btn" title="Alternar modo daltonismo"
                        style="display:inline-flex; align-items:center; gap:6px; background:#004488; color:#fff; border:none; padding:.48rem .85rem; border-radius:10px; cursor:pointer; font-weight:600; font-size:.82rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <span id="daltonismo-label">Modo Daltonismo</span>
                </button>
                <a href="{{ route('tasks.index') }}" class="back-btn">← Volver al calendario</a>
            </div>
        </div>

        <h1>Historial de actividad</h1>
        <p class="subtitle">Registro cronológico de movimientos realizados en tus recordatorios</p>

        <div class="timeline">
            @forelse($registros as $registro)
                @php
                    $claseBadge = match($registro->accion) {
                        'Creación' => 'badge-creacion',
                        'Actualización' => 'badge-actualizacion',
                        default => 'badge-eliminacion',
                    };
                @endphp
                <article class="item">
                    <div class="item-left">
                        <span class="badge {{ $claseBadge }}">{{ $registro->accion }}</span>
                        <span class="detail">{{ $registro->detalle }}</span>
                    </div>
                    <span class="time">{{ $registro->created_at->format('d/m/Y H:i') }}</span>
                </article>
            @empty
                <div class="empty">
                    Aún no hay movimientos registrados. Crea, edita o elimina un recordatorio para ver tu historial aquí.
                </div>
            @endforelse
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