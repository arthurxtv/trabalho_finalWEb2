<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página inicial</title>
</head>
<body>

    <h1>Página inicial</h1>

    <p>Olá, <?= htmlspecialchars($nome) ?>.</p>
    <p>Seu perfil é <?= htmlspecialchars($perfil) ?>.</p>

    <?php if ($perfil === 'cliente'): ?>

        <h2>Área do cliente</h2>

        <ul>
            <li>
                <a href="index.php?acao=catalogo">
                    Consultar catálogo de atividades
                </a>
            </li>

            <li>
                <a href="index.php?acao=minhas_solicitacoes">
                    Minhas solicitações
                </a>
            </li>
        </ul>

    <?php elseif ($perfil === 'admin'): ?>

        <h2>Área administrativa</h2>

        <ul>
            <li>
                <a href="index.php?acao=itens">
                    Gerenciar itens
                </a>
            </li>

            <li>
                <a href="index.php?acao=solicitacoes">
                    Gerenciar solicitações
                </a>
            </li>
        </ul>

    <?php endif; ?>

    <form method="post" action="index.php?acao=logout">
        <button type="submit">Sair</button>
    </form>

</body>
</html>