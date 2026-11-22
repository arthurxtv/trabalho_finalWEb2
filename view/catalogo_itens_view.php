<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <base href="<?= htmlspecialchars(BASE_URL) ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Hub | Catálogo de atividades</title>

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

            <?php if ($logado): ?>
                <form method="post" action="<?= htmlspecialchars(rota('logout')) ?>">
                    <button type="submit" class="btn btn-sair">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Sair
                    </button>
                </form>
            <?php else: ?>
                <a href="<?= htmlspecialchars(rota('login')) ?>" class="btn btn-sair">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Entrar
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <section class="hero hero-pagina">
        <div class="container">
            <a class="link-voltar" href="<?= htmlspecialchars(rota('home')) ?>">
                <i class="bi bi-arrow-left"></i> Voltar ao início
            </a>

            <h1 class="mt-3">
                Catálogo de <span class="destaque">atividades</span>
            </h1>

            <p class="text-white-50 mb-0">
                Escolha uma atividade e veja os detalhes.
            </p>
        </div>
    </section>

    <main class="container conteudo">

        <?php if (empty($itens)): ?>

            <div class="card-box vazio">
                <i class="bi bi-grid"></i>
                Nenhum item disponível no momento.
            </div>

        <?php else: ?>

            <div class="row g-4">
                <?php foreach ($itens as $item): ?>

                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card-funcionalidade">

                            <div class="icone-card">
                                <i class="bi bi-lightning-charge"></i>
                            </div>

                            <h3>
                                <?= htmlspecialchars($item['atividade'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p class="mb-3">
                                <span class="badge-modalidade">
                                    <?= htmlspecialchars($item['modalidade'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </p>

                            <p class="info-linha">
                                <i class="bi bi-people me-1"></i>
                                Vagas: <strong><?= (int) $item['vagas'] ?></strong>
                            </p>

                            <p class="preco mb-4">
                                R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?>
                            </p>

                            <a href="<?= htmlspecialchars(rota('detalhes_item', (int) $item['id'])) ?>" class="btn-acessar">
                                Ver detalhes
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>
                    </div>

                <?php endforeach; ?>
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
