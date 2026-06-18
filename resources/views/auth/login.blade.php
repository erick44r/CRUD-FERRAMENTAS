<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistema de Ferramentas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #0a0e1a;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }
        .auth-card {
            background: #0d1b2e;
            border: 1px solid #1e4080;
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
        }
        .auth-icon { font-size: 2.5rem; text-align: center; margin-bottom: 12px; }
        .auth-title { color: #e8820c; font-weight: 700; font-size: 1.6rem; text-align: center; margin-bottom: 6px; }
        .auth-subtitle { color: #6b8099; text-align: center; font-size: 0.88rem; margin-bottom: 28px; }
        label { color: #c8d8f0; font-weight: 600; font-size: 0.85rem; display: block; margin-bottom: 4px; }
        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            background: #0a0e1a;
            border: 1px solid #1e4080;
            color: #fff;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.95rem;
            margin-bottom: 16px;
            outline: none;
            transition: border-color 0.2s;
        }
        input:focus { border-color: #e8820c; box-shadow: 0 0 0 3px rgba(232,130,12,0.2); }
        input::placeholder { color: #4a6080; }
        .form-check-label { color: #6b8099; font-size: 0.85rem; font-weight: 400; }
        .btn-login {
            background: #e8820c;
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 8px;
            padding: 12px;
            width: 100%;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }
        .btn-login:hover { background: #f59a2e; }
        .auth-divider { border-color: #1e4080; margin: 20px 0; }
        .auth-link { color: #e8820c; font-size: 0.88rem; text-decoration: none; }
        .auth-link:hover { color: #f59a2e; }
        .text-danger { color: #ff6b6b; font-size: 0.82rem; display: block; margin-top: -12px; margin-bottom: 10px; }
        .alert-success { background: #0d2e1a; border: 1px solid #e8820c; color: #4dff91; border-radius: 8px; padding: 10px 14px; margin-bottom: 16px; font-size: 0.88rem; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-icon">⚙️</div>
        <div class="auth-title">Sistema de Ferramentas</div>
        <div class="auth-subtitle">Faça login para continuar</div>

        @if(session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label>E-mail</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   placeholder="seu@email.com" required autofocus>
            @error('email')<span class="text-danger">{{ $message }}</span>@enderror

            <label>Senha</label>
            <input type="password" name="password" placeholder="••••••••" required>
            @error('password')<span class="text-danger">{{ $message }}</span>@enderror

            <div class="form-check mb-2">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Lembrar de mim</label>
            </div>

            <button type="submit" class="btn-login">Entrar</button>

            <hr class="auth-divider">

            <div class="text-center">
                <span style="color:#6b8099; font-size:0.85rem;">Não tem conta?</span>
                <a href="{{ route('register') }}" class="auth-link ml-1">Cadastrar-se</a>
            </div>
        </form>
        <div class="text-center mt-3">
    <a href="{{ url('/') }}" class="btn-voltar">
        ← Voltar para o início
    </a>
</div>
    </div>
</body>
</html>
