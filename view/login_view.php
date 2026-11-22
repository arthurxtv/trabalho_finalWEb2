<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <base href="<?= htmlspecialchars(BASE_URL) ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Hub | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/estilo.css?v=2">
</head>
<body class="auth-body">

    <div class="auth-card">

        <div class="text-center mb-4">
            <span class="marca"><i class="bi bi-activity"></i> FITNESS HUB</span>
            <h1 class="mt-3">Entrar na sua conta</h1>
            <p class="text-secondary mb-0">Acesse para continuar.</p>
        </div>

        <?php if ($erro !== ''): ?>
            <div class="alerta alerta-erro">
                <?= htmlspecialchars($erro) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars(rota('autenticar')) ?>">
            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input class="form-control" id="email" name="email" type="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label" for="senha">Senha</label>
                <input class="form-control" id="senha" name="senha" type="password" required>
            </div>

            <button type="submit" class="btn-acessar w-100">
                Entrar
                <i class="bi bi-arrow-right ms-1"></i>
            </button>

            <a href="<?= htmlspecialchars(rota('catalogo')) ?>" class="btn-secundario w-100 mt-2 text-center">
                <i class="bi bi-grid me-1"></i>
                Ir para o catálogo
            </a>
        </form>

        <p class="text-center mt-4 mb-0">
            Ainda não tem conta?
            <a class="auth-link" href="<?= htmlspecialchars(rota('cadastro')) ?>">Criar uma conta</a>
        </p>

    </div>

</body>
</html>