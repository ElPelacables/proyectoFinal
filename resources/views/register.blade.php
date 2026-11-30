<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro — Memento</title>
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

        .register-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 24px;
            padding: 2.35rem 2.25rem;
            box-shadow: 0 16px 40px rgba(26, 16, 96, 0.12);
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 1.35rem;
        }

        .brand-logo {
            width: 34px;
            height: 34px;
            background: #0f172a;
            border-radius: 10px;
            display: inline-block;
        }

        .brand-name {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.02em;
        }

        h1 {
            font-size: 1.55rem;
            font-weight: 700;
            text-align: center;
            color: #0f172a;
            margin-bottom: 0.35rem;
        }

        .subtitle {
            text-align: center;
            font-size: 0.9rem;
            color: var(--muted);
            margin-bottom: 1.6rem;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.85rem;
            list-style-position: inside;
        }

        .form-group {
            margin-bottom: 1.05rem;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.38rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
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

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            background: #ffffff;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(83, 156, 232, 0.2);
        }

        .hint {
            display: block;
            font-size: 0.76rem;
            color: var(--muted);
            margin-top: 0.35rem;
        }

        .btn-submit {
            width: 100%;
            padding: 0.8rem;
            margin-top: 0.5rem;
            font-size: 0.98rem;
            font-weight: 600;
            font-family: inherit;
            color: #ffffff;
            background: var(--blue);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(83, 156, 232, 0.35);
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-submit:hover {
            background: var(--blue-hover);
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .footer-text {
            margin-top: 1.4rem;
            padding-top: 1.2rem;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 0.88rem;
            color: var(--muted);
        }

        .footer-text a {
            color: var(--navy);
            font-weight: 700;
            text-decoration: none;
        }

        .footer-text a:hover {
            color: var(--purple);
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <main class="register-card">
        <div class="brand">
            <span class="brand-logo"></span>
            <span class="brand-name">Recordery</span>
        </div>

        <h1>Crear cuenta</h1>
        <p class="subtitle">Regístrate para organizar tus recordatorios y tareas</p>

        @if ($errors->any())
            <ul class="alert-error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="form-group">
                <label for="name">Nombre completo</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Tu nombre" required>
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="ejemplo@correo.com" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
                <span class="hint">Mínimo 8 caracteres, incluyendo mayúscula, minúscula, número y símbolo.</span>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-submit">Registrarse</button>
        </form>

        <p class="footer-text">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
        </p>
    </main>
</body>
</html>