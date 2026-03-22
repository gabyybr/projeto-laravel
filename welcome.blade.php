<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema Escolar</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            height: 100vh;
            background: url('https://images.unsplash.com/photo-1588072432836-e10032774350') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .box {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<div class="box">
    <h1 class="mb-3">📚 Sistema Escolar</h1>
    <p class="mb-4">Bem-vindo ao sistema de gerenciamento de alunos</p>

    <a href="/login" class="btn btn-primary mb-2 w-100">🔐 Fazer Login</a>

    <a href="/register" class="btn btn-outline-secondary w-100">📝 Criar Conta</a>
</div>

</body>
</html>