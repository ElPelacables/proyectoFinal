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
    </style>
</head>
<body>
    <main class="container">
        <div class="top-bar">
            <div class="brand">
                <span class="brand-logo"></span>
                <span class="brand-name">Recordery</span>
            </div>
            <a href="{{ route('tasks.index') }}" class="back-btn">← Volver al calendario</a>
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