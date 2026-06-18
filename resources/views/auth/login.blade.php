<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistema de Ferramentas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class ="auth-page">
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
