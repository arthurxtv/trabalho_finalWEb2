<?php
$sucesso = $_SESSION['sucesso_solicitacao'] ?? '';
$erro = $_SESSION['erro_solicitacao'] ?? '';

unset($_SESSION['sucesso_solicitacao'], $_SESSION['erro_solicitacao']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <base href="<?= htmlspecialchars(BASE_URL) ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Hub | Minhas solicitações</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/estilo.css?v=2">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-fitness">
        <div class="container py-2">
            <a class="navbar-brand marca" href="<?= htmlspecialchars(rota('home')) ?>">
                <i class="bi bi-activity"></i>
                FITNESS HUB
            </a>

            <form method="post" action="<?= htmlspecialchars(rota('logout')) ?>">
                <button type="submit" class="btn btn-sair">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Sair
                </button>
            </form>
        </div>
    </nav>

    <section class="hero hero-pagina">
        <div class="container">
            <a class="link-voltar" href="<?= htmlspecialchars(rota('home')) ?>">
                <i class="bi bi-arrow-left"></i> Voltar ao início
            </a>

            <h1 class="mt-3">
                Minhas <span class="destaque">solicitações</span>
            </h1>

            <p class="text-white-50 mb-0">
                Acompanhe o status de cada pedido.
            </p>
        </div>
    </section>

    <main class="container conteudo">

        <?php if ($sucesso !== ''): ?>
            <div class="alerta alerta-sucesso">
                <?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($erro !== ''): ?>
            <div class="alerta alerta-erro">
                <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($solicitacoes)): ?>

            <div class="card-box vazio">
                <i class="bi bi-clipboard-check"></i>
                Você ainda não realizou nenhuma solicitação.
            </div>

        <?php else: ?>

            <div class="tabela-wrapper">
                <div class="table-responsive">
                    <table class="table tabela-fitness align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Atividade</th>
                                <th>Quantidade</th>
                                <th>Data</th>
                                <th>Status</th>
                                <th>Ação</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($solicitacoes as $solicitacao): ?>
                                <tr>
                                    <td><?= (int) $solicitacao['id'] ?></td>

                                    <td>
                                        <?= htmlspecialchars($solicitacao['atividade'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td><?= (int) $solicitacao['quantidade'] ?></td>

                                    <td>
                                        <?= htmlspecialchars($solicitacao['data_solicitacao'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <span class="status status-<?= htmlspecialchars(strtolower($solicitacao['status']), ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($solicitacao['status'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($solicitacao['status'] === 'Pendente'): ?>

                                            <form
                                                method="post"
                                                action="<?= htmlspecialchars(rota('cancelar_solicitacao')) ?>"
                                                onsubmit="return confirm('Deseja cancelar esta solicitação?');"
                                            >
                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int) $solicitacao['id'] ?>"
                                                >

                                                <button type="submit" class="btn-perigo">Cancelar</button>
                                            </form>

                                        <?php else: ?>

                                            <span class="text-secondary">Não disponível</span>

                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php endif; ?>

        <div class="mt-4">
            <a href="<?= htmlspecialchars(rota('catalogo')) ?>" class="btn-acessar">
                Consultar catálogo
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

    </main>

    <footer class="container text-center rodape">
        <p class="mb-0">
            Fitness Hub &copy; <?= date('Y') ?>.
            Todos os direitos reservados.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
