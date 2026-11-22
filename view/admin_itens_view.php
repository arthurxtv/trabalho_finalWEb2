<?php
$sucesso = $_SESSION['sucesso_item'] ?? '';
$erro = $_SESSION['erro_item'] ?? '';

unset($_SESSION['sucesso_item'], $_SESSION['erro_item']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <base href="<?= htmlspecialchars(BASE_URL) ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Hub | Gerenciar itens</title>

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
                Gerenciar <span class="destaque">itens</span>
            </h1>

            <p class="text-white-50 mb-0">
                Cadastre, edite e exclua as atividades.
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

        <div class="mb-4">
            <a href="<?= htmlspecialchars(rota('novo_item')) ?>" class="btn-acessar">
                <i class="bi bi-plus-lg me-1"></i>
                Cadastrar novo item
            </a>
        </div>

        <?php if (empty($itens)): ?>

            <div class="card-box vazio">
                <i class="bi bi-gear"></i>
                Nenhum item cadastrado.
            </div>

        <?php else: ?>

            <div class="tabela-wrapper">
                <div class="table-responsive">
                    <table class="table tabela-fitness align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Atividade</th>
                                <th>Modalidade</th>
                                <th>Vagas</th>
                                <th>Preço</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($itens as $item): ?>
                                <tr>
                                    <td><?= (int) $item['id'] ?></td>

                                    <td>
                                        <?= htmlspecialchars($item['atividade'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <span class="badge-modalidade">
                                            <?= htmlspecialchars($item['modalidade'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>

                                    <td><?= (int) $item['vagas'] ?></td>

                                    <td>
                                        R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2 align-items-center">
                                            <a
                                                class="btn-secundario btn-pequeno"
                                                href="<?= htmlspecialchars(rota('editar_item', (int) $item['id'])) ?>"
                                            >
                                                <i class="bi bi-pencil me-1"></i>Editar
                                            </a>

                                            <form
                                                method="post"
                                                action="<?= htmlspecialchars(rota('excluir_item')) ?>"
                                                onsubmit="return confirm('Deseja realmente excluir este item?');"
                                            >
                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int) $item['id'] ?>"
                                                >

                                                <button type="submit" class="btn-perigo">
                                                    <i class="bi bi-trash me-1"></i>Excluir
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php endif; ?>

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
