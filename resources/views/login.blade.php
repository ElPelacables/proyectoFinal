<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión — Memento</title>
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

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 24px;
            padding: 2.5rem 2.25rem;
            box-shadow: 0 16px 40px rgba(26, 16, 96, 0.12);
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 1.5rem;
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
            margin-bottom: 1.75rem;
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

        .alert-success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.85rem;
            font-weight: 500;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.15rem;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.4rem;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.75rem 0.95rem;
            font-size: 0.95rem;
            font-family: inherit;
            color: #0f172a;
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 12px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            background: #ffffff;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(83, 156, 232, 0.2);
        }

        .forgot-row {
            display: flex;
            justify-content: flex-end;
            margin-top: -0.4rem;
            margin-bottom: 1.35rem;
        }

        .forgot-link {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--purple);
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 0.8rem;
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
            margin-top: 1.5rem;
            padding-top: 1.25rem;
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
    <main class="login-card">
        <div class="brand">
            <span class="brand-logo"></span>
            <span class="brand-name">Recordery</span>
        </div>

        <h1>Inicio de sesión</h1>
        <p class="subtitle">Ingresa tus credenciales para gestionar tu agenda</p>

        @if ($errors->any())
            <ul class="alert-error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @if (session('success'))
            <p class="alert-success">{{ session('success') }}</p>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="ejemplo@correo.com" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="forgot-row">
                <a href="/recuperar" class="forgot-link">¿Olvidaste tu contraseña? Recuperar aquí</a>
            </div>

            <button type="submit" class="btn-submit">Ingresar</button>
        </form>

        <p class="footer-text">
            ¿No tienes una cuenta? <a href="{{ route('register') }}">Regístrate aquí</a>
        </p>
    </main>
</body>
</html>