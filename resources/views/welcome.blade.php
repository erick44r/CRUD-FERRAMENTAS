<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ferramentas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class ="auth-page">
    <div class="welcome-card">
        <div class="welcome-icon">⚙️</div>
        <div class="welcome-title">Sistema de <span>Ferramentas</span></div>
        <div class="welcome-subtitle">Gerencie seu estoque com facilidade</div>
        <div>
            <a href="{{ route('login') }}" class="btn-entrar">Entrar</a>
            <a href="{{ route('register') }}" class="btn-cadastrar">Cadastrar-se</a>
        </div>
        <hr class="divider">
        <div class="welcome-footer">Laboratório de Software — Técnico em Informática</div>
    </div>
</body>
</html>
