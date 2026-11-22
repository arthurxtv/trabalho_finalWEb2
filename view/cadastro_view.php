<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <base href="<?= htmlspecialchars(BASE_URL) ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Hub | Cadastro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/estilo.css?v=2">
</head>
<body class="auth-body">

    <div class="auth-card">

        <div class="text-center mb-4">
            <span class="marca"><i class="bi bi-activity"></i> FITNESS HUB</span>
            <h1 class="mt-3">Crie sua conta</h1>
            <p class="text-secondary mb-0">Preencha os dados para se cadastrar.</p>
        </div>

        <?php if ($sucesso !== ''): ?>
            <div class="alerta alerta-sucesso">
                <?= htmlspecialchars($sucesso) ?>
            </div>
        <?php endif; ?>

        <?php if ($erros !== []): ?>
            <div class="alerta alerta-erro">
                <ul class="mb-0 ps-3">
                    <?php foreach ($erros as $erro): ?>
                        <li><?= htmlspecialchars($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars(rota('registrar')) ?>">
            <div class="mb-3">
                <label class="form-label" for="nome">Nome</label>
                <input class="form-control" id="nome" name="nome" type="text" value="<?= htmlspecialchars($campos['nome'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input class="form-control" id="email" name="email" type="email" value="<?= htmlspecialchars($campos['email'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="senha">Senha</label>
                <input class="form-control" id="senha" name="senha" type="password" required>
            </div>

            <div class="mb-4">
                <label class="form-label" for="confirmar_senha">Confirme a senha</label>
                <input class="form-control" id="confirmar_senha" name="confirmar_senha" type="password" required>
            </div>

            <button type="submit" class="btn-acessar w-100">
                Cadastrar
                <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>

        <p class="text-center mt-4 mb-0">
            <a class="auth-link" href="<?= htmlspecialchars(rota('login')) ?>">
                <i class="bi bi-arrow-left"></i> Voltar para o login
            </a>
        </p>

    </div>

</body>
</html>
