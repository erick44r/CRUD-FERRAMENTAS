<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Ferramentas</title>
        <link rel="stylesheet" 
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class='d-flex justify-content-center align-items-center' 
        style="min-height: 100vh;">
    <div class="text-center">
        <h1 class="mb-2">
            <i class="fas fa-wrench"></i> Cadastro de Ferramentas
        </h1>
        <p class="text-muted mb-4">
            Bem-vindo ao sistema de cadastro de ferramentas! 
            Aqui você pode gerenciar suas ferramentas de forma fácil e eficiente. 
        </p>
        <a href="{{ route('login') }}" class="btn btn-primary btn-lg mr-2">
            Entrar
        </a>

            <a href="{{ route('register') }}" class="btn btn-success btn-lg">
            Registrar-se
            </a>
    </div>
    
</body>
</html>