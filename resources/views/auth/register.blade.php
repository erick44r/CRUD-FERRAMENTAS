<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro — Sistema de Ferramentas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
   <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class ="auth-page">
    <div class="auth-card">
        <div class="auth-icon">⚙️</div>
        <div class="auth-title">Criar Conta</div>
        <div class="auth-subtitle">Preencha os dados para se cadastrar</div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <label>Nome</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   placeholder="Seu nome completo" required autofocus>
            @error('name')<span class="text-danger">{{ $message }}</span>@enderror

            <label>E-mail</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   placeholder="seu@email.com" required>
            @error('email')<span class="text-danger">{{ $message }}</span>@enderror

            <label>Senha</label>
            <input type="password" name="password"
                   placeholder="Mínimo 8 caracteres" required>
            @error('password')<span class="text-danger">{{ $message }}</span>@enderror

            <label>Confirmar Senha</label>
            <input type="password" name="password_confirmation"
                   placeholder="Repita a senha" required>

            <button type="submit" class="btn-register">Cadastrar</button>

            <hr class="auth-divider">

            <div class="text-center">
                <span style="color:#6b8099; font-size:0.85rem;">Já tem conta?</span>
                <a href="{{ route('login') }}" class="auth-link ml-1">Fazer login</a>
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
