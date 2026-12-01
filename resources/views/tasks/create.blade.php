<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo recordatorio — Recordery</title>
    <style>
        :root {
            --blue: #539ce8;
            --blue-hover: #3f88d6;
            --sky: #b4dbf5;
            --navy: #1a1060;
            --purple: #6d4fe0;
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

        .form-card {
            width: 100%;
            max-width: 560px;
            background: #ffffff;
            border-radius: 24px;
            padding: 2.25rem 2rem;
            box-shadow: 0 16px 40px rgba(26, 16, 96, 0.12);
        }

        .header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem 1rem;
            margin-bottom: 1rem;
            padding-bottom: 0.85rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .brand-logo {
            width: 24px;
            height: 24px;
            background: #0f172a;
            border-radius: 7px;
            display: inline-block;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 1rem;
            font-weight: 700;
            color: var(--navy);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .back-link {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--muted);
            text-decoration: none;
            white-space: nowrap;
        }

        .back-link:hover {
            color: var(--navy);
        }

        h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 0.25rem;
            margin-bottom: 0.25rem;
        }

        .subtitle {
            font-size: 0.9rem;
            color: var(--muted);
            margin-bottom: 1.65rem;
        }

        .group {
            margin-bottom: 1.15rem;
        }

        .date-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.4rem;
        }

        input[type="text"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 0.72rem 0.95rem;
            font-size: 0.95rem;
            font-family: inherit;
            color: #0f172a;
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 12px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
        }

        textarea {
            resize: vertical;
            min-height: 92px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            background: #ffffff;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(83, 156, 232, 0.2);
        }

        .error {
            color: #dc2626;
            font-size: 0.82rem;
            margin-top: 0.35rem;
            font-weight: 500;
        }

        .actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.6rem;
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

        /* PALETA ACCESIBLE DE ALTO CONTRASTE PARA DALTONISMO (OKABE-ITO) */
        body.modo-daltonismo {
            background: #f4f1ea !important;
            color: #111111 !important;
        }
        body.modo-daltonismo .form-card {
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
        body.modo-daltonismo .back-link {
            border: 1px solid #111111 !important;
            color: #111111 !important;
            padding: 0.35rem 0.65rem;
            border-radius: 8px;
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
        body.modo-daltonismo input:focus,
        body.modo-daltonismo textarea:focus,
        body.modo-daltonismo select:focus {
            border-color: #004488 !important;
            box-shadow: 0 0 0 3px rgba(0, 68, 136, 0.25) !important;
        }

        @media (max-width: 520px) {
            .date-grid {
                grid-template-columns: 1fr;
            }
            .form-card {
                padding: 1.5rem 1.25rem;
            }
        }
    </style>
</head>
<body>
    <script>
        if (localStorage.getItem('memento_daltonismo') === '1') {
            document.body.classList.add('modo-daltonismo');
        }
    </script>

    <main class="form-card">
        <div class="header-row">
            <div class="brand">
                <span class="brand-logo"></span>
                <span class="brand-name">Recordery</span>
            </div>

            <div class="header-right">
                <button type="button" id="daltonismo-btn" title="Alternar modo daltonismo"
                        style="display:inline-flex; align-items:center; gap:6px; background:#004488; color:#fff; border:none; padding:.42rem .75rem; border-radius:10px; cursor:pointer; font-weight:600; font-size:.8rem; white-space:nowrap;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <span id="daltonismo-label">Modo Daltonismo</span>
                </button>

                <a href="{{ route('tasks.index') }}" class="back-link">← Volver al calendario</a>
            </div>
        </div>

        <h1>Nuevo recordatorio</h1>
        <p class="subtitle">Completa los detalles para agendar un nuevo recordatorio</p>

        <form action="{{ route('tasks.store') }}" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="group">
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Entregar proyecto final">
                @error('nombre') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3" placeholder="Detalles opcionales del recordatorio...">{{ old('descripcion') }}</textarea>
                @error('descripcion') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="date-grid">
                <div class="group">
                    <label for="fecha_inicio">Fecha de inicio *</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio') }}">
                    @error('fecha_inicio') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="group">
                    <label for="fecha_fin">Fecha de fin *</label>
                    <input type="date" id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin') }}">
                    @error('fecha_fin') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="group">
                <label for="estado">Estado *</label>
                <select id="estado" name="estado">
                    @foreach(['Pendiente', 'En progreso', 'Completada'] as $estado)
                        <option value="{{ $estado }}" {{ old('estado', 'Pendiente') === $estado ? 'selected' : '' }}>
                            {{ $estado }}
                        </option>
                    @endforeach
                </select>
                @error('estado') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="group">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-weight:600; color:#0f172a; margin-bottom:0;">
                    <input type="checkbox" name="prioritario" value="1" {{ old('prioritario') ? 'checked' : '' }}>
                    <span>🔥 Marcar como recordatorio prioritario</span>
                </label>
            </div>

            <div class="actions">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar recordatorio</button>
            </div>
        </form>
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