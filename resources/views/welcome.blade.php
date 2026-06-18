<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ferramentas</title>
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
        .welcome-card {
            text-align: center;
            padding: 60px 40px;
            background: #0d1b2e;
            border: 1px solid #1e4080;
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.5);
            max-width: 480px;
            width: 100%;
        }
        .welcome-icon { font-size: 3.5rem; margin-bottom: 16px; }
        .welcome-title {
            color: #fff;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .welcome-title span { color: #e8820c; }
        .welcome-subtitle {
            color: #6b8099;
            font-size: 0.95rem;
            margin-bottom: 36px;
        }
        .btn-entrar {
            background: #e8820c;
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 10px;
            padding: 12px 36px;
            font-size: 1rem;
            transition: background 0.2s;
            margin: 6px;
            display: inline-block;
            text-decoration: none;
        }
        .btn-entrar:hover { background: #f59a2e; color: #fff; text-decoration: none; }
        .btn-cadastrar {
            background: transparent;
            border: 2px solid #e8820c;
            color: #e8820c;
            font-weight: 700;
            border-radius: 10px;
            padding: 12px 36px;
            font-size: 1rem;
            transition: all 0.2s;
            margin: 6px;
            display: inline-block;
            text-decoration: none;
        }
        .btn-cadastrar:hover {
            background: #e8820c;
            color: #fff;
            text-decoration: none;
        }
        .divider {
            border-color: #1e4080;
            margin: 28px 0 20px;
        }
        .welcome-footer {
            color: #3a5070;
            font-size: 0.8rem;
            margin-top: 8px;
        }
    </style>
</head>
<body>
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
