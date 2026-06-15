<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ferramentas</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="d-flex justify-content-center align-items-center bg-dark"
      style="height: 100vh;">
    <div class="text-center">
        <h1 class="mb-2 text-white">
            ⚙️ Sistema de Ferramentas
        </h1>
        <p class="text-muted mb-4">Gerencie seu estoque de ferramentas</p>
        <a href="{{ route('login') }}" class="btn btn-primary btn-lg mr-2">
            Entrar
        </a>
        <a href="{{ route('register') }}" class="btn btn-success btn-lg">
            Cadastrar-se
        </a>
    </div>
</body>
</html>