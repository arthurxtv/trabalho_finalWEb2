<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <base href="<?= htmlspecialchars(BASE_URL) ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Hub | Detalhes da atividade</title>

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
            <a class="link-voltar" href="<?= htmlspecialchars(rota('catalogo')) ?>">
                <i class="bi bi-arrow-left"></i> Voltar ao catálogo
            </a>

            <h1 class="mt-3">
                <span class="destaque"><?= htmlspecialchars($item['atividade'], ENT_QUOTES, 'UTF-8') ?></span>
            </h1>

            <p class="text-white-50 mb-0">Detalhes da atividade</p>
        </div>
    </section>

    <main class="container conteudo">

        <div class="row g-4">

            <div class="col-12 col-md-6">
                <div class="card-funcionalidade">

                    <div class="icone-card">
                        <i class="bi bi-lightning-charge"></i>
                    </div>

                    <h3>Informações</h3>

                    <p class="mb-3">
                        <span class="badge-modalidade">
                            <?= htmlspecialchars($item['modalidade'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </p>

                    <p class="info-linha">
                        <i class="bi bi-people me-1"></i>
                        <strong>Quantidade de vagas:</strong>
                        <?= (int) $item['vagas'] ?>
                    </p>

                    <p class="info-linha mb-1">
                        <i class="bi bi-tag me-1"></i>
                        <strong>Preço:</strong>
                    </p>

                    <p class="preco mb-0">
                        R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?>
                    </p>

                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card-funcionalidade">

                    <div class="icone-card">
                        <i class="bi bi-clipboard-check"></i>
                    </div>

                    <h3>Solicitar vaga</h3>

                    <p class="info-linha">
                        Garanta uma vaga nesta atividade com um clique.
                    </p>

                    <?php if (!$logado): ?>

                        <a href="<?= htmlspecialchars(rota('login')) ?>" class="btn-acessar mt-4">
                            Entrar para solicitar
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    <?php else: ?>

                    <form method="post" action="<?= htmlspecialchars(rota('solicitar_item')) ?>" class="mt-4">

                        <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
                        <input type="hidden" name="quantidade" value="1">

                        <?php if ((int) $item['vagas'] > 0): ?>
                            <button type="submit" class="btn-acessar">
                                <i class="bi bi-plus-lg me-1"></i>
                                Solicitar vaga
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn-secundario" disabled>
                                Sem vagas disponíveis
                            </button>
                        <?php endif; ?>

                    </form>

                    <?php endif; ?>

                </div>
            </div>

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
