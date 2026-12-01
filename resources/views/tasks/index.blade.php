<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memento — Organizador de Tareas y Calendario</title>
    <link rel="stylesheet" href="{{ asset('memento/styles.css') }}">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        /* CONTROLES MÓVILES (OCULTOS EN ESCRITORIO) */
        .mobile-menu-btn {
            display: none;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            color: #0f172a;
            border: none;
            border-radius: 11px;
            width: 38px;
            height: 38px;
            font-size: 1.15rem;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.1);
        }

        .mobile-drawer-header {
            display: none;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.15rem;
        }

        .sidebar-close-btn {
            background: #ffffff;
            color: #0f172a;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);
        }

        .cta-create-mobile {
            display: none;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #ffffff;
            color: #0f172a;
            font-size: 1.35rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1);
            flex-shrink: 0;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.42);
            z-index: 25;
        }

        .sidebar-backdrop.active {
            display: block;
        }

        /* DISEÑO RESPONSIVE PARA CELULAR (ESTILO MOCKUP) */
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: inline-flex;
            }

            .desktop-brand {
                display: none !important;
            }

            .mobile-drawer-header {
                display: flex;
            }

            aside.sidebar {
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                z-index: 30 !important;
                width: 82% !important;
                max-width: 310px !important;
                border-top-right-radius: 22px;
                border-bottom-right-radius: 22px;
                box-shadow: 8px 0 28px rgba(15, 23, 42, 0.22);
            }

            aside.sidebar.open {
                transform: translateX(0);
            }

            header.topbar {
                left: 0 !important;
                height: 62px !important;
                padding: 0 0.9rem !important;
                gap: 10px;
            }

            header.topbar .search-form {
                width: auto !important;
                flex: 1;
                min-width: 0;
            }

            header.topbar .search-form input {
                border-radius: 999px !important;
                padding: 0.5rem 1rem !important;
                font-size: 0.88rem;
            }

            header.topbar .user-name-top {
                display: none;
            }

            header.topbar #daltonismo-label {
                display: none;
            }

            header.topbar #daltonismo-btn {
                padding: 0.45rem !important;
                border-radius: 50% !important;
            }

            main.main-content {
                margin-left: 0 !important;
                padding-top: 62px !important;
            }

            .main-inner {
                padding: 1.1rem 0.95rem !important;
            }

            .greeting-row {
                align-items: flex-start !important;
                gap: 0.75rem;
                margin-bottom: 1.15rem !important;
            }

            .greeting-row h1 {
                font-size: 1.45rem !important;
            }

            .greeting-row p {
                font-size: 0.85rem !important;
            }

            .cta-create-desktop {
                display: none !important;
            }

            .cta-create-mobile {
                display: inline-flex;
            }

            .calendar-header {
                padding: 0.85rem 1rem !important;
                gap: 8px;
            }

            .calendar-header h2 {
                font-size: 1.1rem !important;
            }

            .calendar-scroll {
                overflow-x: auto;
            }

            .calendar-grid-wrap {
                min-width: 490px;
            }

            .tasks-grid {
                grid-template-columns: 1fr !important;
            }
        }

        /* PALETA ACCESIBLE DE ALTO CONTRASTE PARA DALTONISMO (OKABE-ITO) */
        body.modo-daltonismo,
        body.modo-daltonismo .app-shell {
            background: #f4f1ea !important;
            color: #111111 !important;
        }
        body.modo-daltonismo aside.sidebar {
            background: #004488 !important;
            border-right: 3px solid #111111 !important;
        }
        body.modo-daltonismo header.topbar {
            background: #0055aa !important;
            border-bottom: 3px solid #111111 !important;
        }
        body.modo-daltonismo section,
        body.modo-daltonismo article {
            border: 2px solid #111111 !important;
        }
        body.modo-daltonismo section > div:first-child {
            background: #004488 !important;
        }
        body.modo-daltonismo #daltonismo-btn {
            background: #ffdd57 !important;
            color: #111111 !important;
            border-color: #111111 !important;
        }
        body.modo-daltonismo button[type="submit"] {
            background: #d55e00 !important;
            color: #ffffff !important;
        }
        body.modo-daltonismo a[href*="tasks/"] {
            border: 1px solid #004488 !important;
        }
    </style>
</head>
<body style="margin:0; font-family:system-ui,-apple-system,sans-serif; background:#bae0ff;">
    @php
        $user = Auth::user();
        $initials = collect(explode(' ', $user->name ?? 'U'))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');
        $currentDate = \Carbon\Carbon::create($year, $month, 1);
        $prevDate = $currentDate->copy()->subMonth();
        $nextDate = $currentDate->copy()->addMonth();
        $daysInMonth = $currentDate->daysInMonth;
        $firstDayOfWeek = $currentDate->dayOfWeekIso;
        $pendingCount = $pendingCount ?? $tasks->where('estado', '!=', 'Completada')->count();
        $priorityCount = $priorityCount ?? $tasks->where('prioritario', true)->count();
    @endphp

    <div class="app-shell" style="min-height:100vh; background:#bae0ff;">
        {{-- FONDO OSCURO AL ABRIR MENÚ EN CELULAR --}}
        <div id="sidebar-backdrop" class="sidebar-backdrop"></div>

        {{-- BARRA LATERAL / DRAWER MÓVIL --}}
        <aside id="app-sidebar" class="sidebar" style="position:fixed; top:0; left:0; bottom:0; width:260px; background:#4596f3; color:#fff; padding:1.25rem; display:flex; flex-direction:column; justify-content:space-between; z-index:20; overflow-y:auto;">
            <div>
                {{-- CABECERA EN ESCRITORIO --}}
                <div class="desktop-brand" style="display:flex; align-items:center; gap:10px; font-weight:700; font-size:1.2rem; margin-bottom:1.5rem;">
                    <span style="width:28px; height:28px; background:#0f172a; border-radius:8px; display:inline-block;"></span>
                    <span>Recordery</span>
                </div>

                {{-- CABECERA "MENÚ" + BOTÓN "X" EN CELULAR --}}
                <div class="mobile-drawer-header">
                    <span style="font-weight:700; font-size:1.15rem; color:#ffffff;">Menú</span>
                    <button type="button" id="sidebar-close-btn" class="sidebar-close-btn" aria-label="Cerrar menú">✕</button>
                </div>

                <a href="{{ route('tasks.create') }}" style="display:block; text-align:center; background:#fff; color:#111827; font-weight:600; padding:.75rem; border-radius:12px; text-decoration:none; margin-bottom:1.15rem; box-shadow:0 2px 6px rgba(15,23,42,.08);">
                    + Nuevo recordatorio
                </a>

                <nav style="display:flex; flex-direction:column; gap:8px;">
                    <a href="{{ route('tasks.index', ['filter' => 'prioritarios', 'search' => request('search')]) }}" style="display:flex; justify-content:space-between; align-items:center; padding:.68rem .9rem; border-radius:11px; background:{{ request('filter') === 'prioritarios' ? '#fff' : 'rgba(255,255,255,.22)' }}; color:{{ request('filter') === 'prioritarios' ? '#111827' : '#fff' }}; font-weight:600; text-decoration:none;">
                        <span>🔥 Prioritarios</span>
                        <span style="background:#fff; color:#111827; border-radius:999px; padding:1px 8px; font-size:.8rem; font-weight:700;">{{ $priorityCount }}</span>
                    </a>
                    <a href="{{ route('tasks.index', ['filter' => 'pendientes', 'search' => request('search')]) }}" style="display:flex; justify-content:space-between; align-items:center; padding:.68rem .9rem; border-radius:11px; background:{{ request('filter') === 'pendientes' ? '#fff' : 'rgba(255,255,255,.22)' }}; color:{{ request('filter') === 'pendientes' ? '#111827' : '#fff' }}; font-weight:600; text-decoration:none;">
                        <span>☆ Pendientes</span>
                        <span style="background:#fff; color:#111827; border-radius:999px; padding:1px 8px; font-size:.8rem; font-weight:700;">{{ $pendingCount }}</span>
                    </a>
                    <a href="{{ route('tasks.index', ['search' => request('search')]) }}" style="display:block; padding:.68rem .9rem; border-radius:11px; background:{{ !request('filter') ? '#fff' : 'rgba(255,255,255,.22)' }}; color:{{ !request('filter') ? '#111827' : '#fff' }}; font-weight:600; text-decoration:none;">
                        📅 Mes
                    </a>
                    <a href="{{ route('tasks.historial') }}" style="display:block; padding:.68rem .9rem; border-radius:11px; background:rgba(255,255,255,.22); color:#fff; font-weight:600; text-decoration:none;">
                        🕒 Historial
                    </a>
                </nav>
            </div>

            {{-- PERFIL DEL USUARIO AUTENTICADO --}}
            <div style="border-top:1px solid rgba(255,255,255,.25); padding-top:1rem;">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:.75rem;">
                    <div style="width:36px; height:36px; border-radius:50%; background:#f97316; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0;">
                        {{ strtoupper($initials) }}
                    </div>
                    <div style="overflow:hidden;">
                        <div style="font-weight:600; font-size:.95rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $user->name }}</div>
                        <div style="font-size:.75rem; opacity:.85; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $user->email }}</div>
                    </div>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <button type="submit" style="width:100%; padding:.55rem; border:none; border-radius:10px; background:#0f172a; color:#fff; cursor:pointer; font-weight:600;">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        {{-- BARRA SUPERIOR FIJA CON HAMBURGUESA Y BUSCADOR PÍLDORA --}}
        <header class="topbar" style="position:fixed; top:0; left:260px; right:0; height:68px; background:#56a3f5; padding:0 2rem; display:flex; justify-content:space-between; align-items:center; z-index:15; box-shadow:0 2px 10px rgba(15,23,42,.08);">
            <div style="display:flex; align-items:center; gap:10px; flex:1; min-width:0;">
                <button type="button" id="mobile-menu-btn" class="mobile-menu-btn" aria-label="Abrir menú">
                    ☰
                </button>

                <form class="search-form" action="{{ route('tasks.index') }}" method="GET" style="width:380px; max-width:100%; position:relative; display:flex; align-items:center;">
                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Buscar recordatorios..."
                           style="width:100%; padding:.55rem 2.2rem .55rem 1rem; border-radius:10px; border:none; outline:none;">
                    @if(request()->filled('search'))
                        <a href="{{ route('tasks.index', request()->only('filter')) }}" title="Limpiar búsqueda"
                           style="position:absolute; right:10px; color:#64748b; text-decoration:none; font-weight:700; font-size:.9rem;">✕</a>
                    @endif
                </form>
            </div>

            <div style="display:flex; align-items:center; gap:12px; flex-shrink:0;">
                <button type="button" id="daltonismo-btn" title="Activar o desactivar modo accesible para daltonismo"
                        style="display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,.22); color:#fff; border:1px solid rgba(255,255,255,.45); padding:.42rem .8rem; border-radius:10px; cursor:pointer; font-weight:600; font-size:.82rem;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <span id="daltonismo-label">Modo Daltonismo</span>
                </button>
                <span class="user-name-top" style="color:#fff; font-weight:600;">{{ $user->name }}</span>
            </div>
        </header>

        {{-- CONTENIDO PRINCIPAL DESPLAZABLE --}}
        <main class="main-content" style="margin-left:260px; padding-top:68px; min-height:100vh;">
            <div class="main-inner" style="padding:1.75rem 2rem; max-width:1150px; width:100%; margin:0 auto;">
                @if(session('success'))
                    <div style="background:#dcfce7; color:#166534; padding:.75rem 1rem; border-radius:10px; margin-bottom:1rem; font-weight:500;">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- SALUDO DINÁMICO --}}
                <div class="greeting-row" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                    <div>
                        <div style="font-size:.75rem; font-weight:700; letter-spacing:.05em; color:#334155; text-transform:uppercase;">
                            {{ now()->translatedFormat('l, d \d\e F') }}
                        </div>
                        <h1 style="margin:.2rem 0; font-size:2rem; color:#0f172a;">Buenos días, {{ $user->name }}</h1>
                        <p style="margin:0; color:#334155;">Tienes {{ $pendingCount }} recordatorios activos en tu agenda.</p>
                    </div>
                    <a class="cta-create-desktop" href="{{ route('tasks.create') }}" style="background:#fff; color:#0f172a; font-weight:600; padding:.7rem 1.2rem; border-radius:12px; text-decoration:none; box-shadow:0 2px 6px rgba(0,0,0,.06);">
                        + Crear recordatorio
                    </a>
                    <a class="cta-create-mobile" href="{{ route('tasks.create') }}" aria-label="Crear recordatorio">+</a>
                </div>

                @if(request()->filled('search'))
                    <div style="background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; padding:.65rem 1rem; border-radius:10px; margin-bottom:1.25rem; display:flex; justify-content:space-between; align-items:center; font-size:.9rem;">
                        <span>Mostrando <strong>{{ $tasks->count() }}</strong> resultado(s) para <strong>«{{ request('search') }}»</strong></span>
                        <a href="{{ route('tasks.index', request()->only('filter')) }}" style="color:#1d4ed8; font-weight:600; text-decoration:none;">Ver todos</a>
                    </div>
                @endif

                {{-- TARJETA DEL CALENDARIO MENSUAL --}}
                <section style="background:#fff; border-radius:18px; overflow:hidden; box-shadow:0 8px 24px rgba(15,23,42,.08); margin-bottom:2rem;">
                    <div class="calendar-header" style="background:#56a3f5; color:#fff; padding:1rem 1.5rem; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span style="font-size:.7rem; background:rgba(15,23,42,.25); padding:2px 8px; border-radius:4px; font-weight:700;">CALENDARIO</span>
                            <h2 style="margin:.25rem 0 0; font-size:1.35rem;">{{ ucfirst($currentDate->translatedFormat('F Y')) }}</h2>
                        </div>
                        <div style="display:flex; gap:6px;">
                            <a href="{{ route('tasks.index') }}" style="background:#fff; color:#0f172a; padding:.4rem .8rem; border-radius:8px; text-decoration:none; font-weight:600; font-size:.82rem;">Hoy</a>
                            <a href="{{ route('tasks.index', ['month' => $prevDate->month, 'year' => $prevDate->year]) }}" style="background:#fff; color:#0f172a; padding:.4rem .7rem; border-radius:8px; text-decoration:none; font-weight:700;">&lt;</a>
                            <a href="{{ route('tasks.index', ['month' => $nextDate->month, 'year' => $nextDate->year]) }}" style="background:#fff; color:#0f172a; padding:.4rem .7rem; border-radius:8px; text-decoration:none; font-weight:700;">&gt;</a>
                        </div>
                    </div>

                    <div class="calendar-scroll">
                        <div class="calendar-grid-wrap">
                            <div style="display:grid; grid-template-columns:repeat(7, 1fr); border-bottom:1px solid #e2e8f0; background:#f8fafc;">
                                @foreach(['LUN', 'MAR', 'MIÉ', 'JUE', 'VIE', 'SÁB', 'DOM'] as $dayName)
                                    <div style="padding:.65rem; text-align:center; font-size:.75rem; font-weight:700; color:#64748b;">{{ $dayName }}</div>
                                @endforeach
                            </div>

                            <div style="display:grid; grid-template-columns:repeat(7, 1fr);">
                                @for($empty = 1; $empty < $firstDayOfWeek; $empty++)
                                    <div style="min-height:92px; border-right:1px solid #f1f5f9; border-bottom:1px solid #f1f5f9; background:#f8fafc;"></div>
                                @endfor

                                @for($day = 1; $day <= $daysInMonth; $day++)
                                    @php
                                        $cellDate = \Carbon\Carbon::create($year, $month, $day)->startOfDay();
                                        $isToday = $cellDate->isToday();
                                        $dayTasks = $tasks->filter(fn($t) => $cellDate->between($t->fecha_inicio->startOfDay(), $t->fecha_fin->startOfDay()));
                                    @endphp
                                    <div style="min-height:92px; padding:.5rem; border-right:1px solid #f1f5f9; border-bottom:1px solid #f1f5f9;">
                                        <div style="margin-bottom:.35rem;">
                                            <span style="display:inline-flex; width:24px; height:24px; align-items:center; justify-content:center; border-radius:50%; font-size:.8rem; font-weight:600; {{ $isToday ? 'background:#4f46e5; color:#fff;' : 'color:#475569;' }}">
                                                {{ $day }}
                                            </span>
                                        </div>
                                        @foreach($dayTasks as $t)
                                            <a href="{{ route('tasks.show', $t) }}" style="display:block; font-size:.75rem; color:#1e40af; background:#eff6ff; padding:2px 6px; border-radius:5px; margin-bottom:3px; text-decoration:none; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                {{ $t->nombre }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </section>

                {{-- TU AGENDA: TARJETAS DE RECORDATORIOS / TAREAS --}}
                <section>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                        <div>
                            <div style="font-size:.7rem; font-weight:700; color:#475569; letter-spacing:.05em;">TU AGENDA</div>
                            <h3 style="margin:.15rem 0 0; font-size:1.25rem; color:#0f172a;">Próximos recordatorios</h3>
                        </div>
                    </div>

                    <div class="tasks-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(250px, 1fr)); gap:1rem;">
                        @forelse($tasks as $task)
                            <article style="background:#fff; border-radius:16px; padding:1.15rem; box-shadow:0 4px 12px rgba(15,23,42,.05); display:flex; flex-direction:column; justify-content:space-between;">
                                <div>
                                    <div style="display:flex; justify-content:space-between; align-items:center; gap:6px; margin-bottom:.5rem;">
                                        <span style="font-size:.7rem; font-weight:700; text-transform:uppercase; color:#2563eb;">
                                            ● {{ $task->estado }}
                                        </span>
                                        @if($task->prioritario)
                                            <span style="font-size:.68rem; font-weight:700; background:#fee2e2; color:#b91c1c; padding:2px 8px; border-radius:999px;">
                                                🔥 PRIORITARIO
                                            </span>
                                        @endif
                                    </div>
                                    <h4 style="margin:0 0 .35rem; font-size:1.05rem; color:#0f172a;">{{ $task->nombre }}</h4>
                                    <p style="margin:0 0 .75rem; font-size:.85rem; color:#64748b;">
                                        {{ $task->fecha_inicio->format('d/m/Y') }} - {{ $task->fecha_fin->format('d/m/Y') }}
                                    </p>
                                    @if($task->descripcion)
                                        <p style="margin:0 0 .85rem; font-size:.82rem; color:#475569;">{{ Str::limit($task->descripcion, 70) }}</p>
                                    @endif
                                </div>

                                <div style="display:flex; gap:6px; border-top:1px solid #f1f5f9; padding-top:.75rem;">
                                    <a href="{{ route('tasks.show', $task) }}" style="flex:1; text-align:center; padding:.35rem; border-radius:8px; background:#f1f5f9; color:#0f172a; text-decoration:none; font-size:.8rem; font-weight:600;">Ver</a>
                                    <a href="{{ route('tasks.edit', $task) }}" style="flex:1; text-align:center; padding:.35rem; border-radius:8px; background:#e0f2fe; color:#0369a1; text-decoration:none; font-size:.8rem; font-weight:600;">Editar</a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta tarea?');" style="flex:1;">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        @method('DELETE')
                                        <button type="submit" style="width:100%; padding:.35rem; border:none; border-radius:8px; background:#fee2e2; color:#b91c1c; cursor:pointer; font-size:.8rem; font-weight:600;">Eliminar</button>
                                    </form>
                                </div>
                            </article>
                        @empty
                            <div style="grid-column:1/-1; background:#fff; border-radius:16px; padding:2rem; text-align:center; color:#64748b;">
                                @if(request()->filled('search'))
                                    No se encontraron recordatorios que coincidan con <strong>«{{ request('search') }}»</strong>.
                                @else
                                    No tienes recordatorios registrados todavía. Haz clic en <strong>+ Nuevo recordatorio</strong> para crear el primero.
                                @endif
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="{{ asset('memento/script.js') }}"></script>
    <script>
        /* DRAWER MÓVIL (MENÚ HAMBURGUESA) */
        (function () {
            const sidebar = document.getElementById('app-sidebar');
            const openBtn = document.getElementById('mobile-menu-btn');
            const closeBtn = document.getElementById('sidebar-close-btn');
            const backdrop = document.getElementById('sidebar-backdrop');

            function abrirMenu() {
                if (sidebar) sidebar.classList.add('open');
                if (backdrop) backdrop.classList.add('active');
            }

            function cerrarMenu() {
                if (sidebar) sidebar.classList.remove('open');
                if (backdrop) backdrop.classList.remove('active');
            }

            if (openBtn) openBtn.addEventListener('click', abrirMenu);
            if (closeBtn) closeBtn.addEventListener('click', cerrarMenu);
            if (backdrop) backdrop.addEventListener('click', cerrarMenu);
        })();

        /* MODO DALTONISMO */
        (function () {
            const btn = document.getElementById('daltonismo-btn');
            const label = document.getElementById('daltonismo-label');
            const CLAVE = 'memento_daltonismo';

            function aplicarModo(activo) {
                document.body.classList.toggle('modo-daltonismo', activo);
                if (label) {
                    label.textContent = activo ? 'Daltonismo: ON' : 'Modo Daltonismo';
                }
            }

            aplicarModo(localStorage.getItem(CLAVE) === '1');

            if (btn) {
                btn.addEventListener('click', function () {
                    const nuevoEstado = !document.body.classList.contains('modo-daltonismo');
                    localStorage.setItem(CLAVE, nuevoEstado ? '1' : '0');
                    aplicarModo(nuevoEstado);
                });
            }
        })();

        /* CIERRE DE SESIÓN POR 1 MINUTO DE INACTIVIDAD */
        (function () {
            const TIEMPO_INACTIVIDAD_MS = 60 * 1000;
            let temporizador;

            function cerrarSesionPorInactividad() {
                const form = document.getElementById('logout-form');
                if (form) {
                    form.submit();
                }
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