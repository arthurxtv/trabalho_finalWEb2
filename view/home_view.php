<?php
$nomeExibicao = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
$perfilExibicao = htmlspecialchars($perfil, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <base href="<?= htmlspecialchars(BASE_URL) ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Fitness Hub | Página inicial</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link rel="stylesheet" href="css/estilo.css?v=2">
</head>

<body>

    <!-- Cabeçalho -->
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

    <!-- Boas-vindas -->
    <section class="hero hero-home">
        <div class="container">

            <span class="perfil-badge mb-3">
                <i class="bi bi-person-circle me-1"></i>
                <?= $perfilExibicao ?>
            </span>

            <h1 class="mt-3">
                Olá, <span class="destaque"><?= $nomeExibicao ?></span>!
            </h1>

            <p class="text-white-50 mb-0">
                <?php if ($perfil === 'cliente'): ?>
                    Encontre atividades, acompanhe suas solicitações
                    e organize sua rotina.
                <?php elseif ($perfil === 'admin'): ?>
                    Gerencie as atividades e acompanhe as solicitações
                    do sistema.
                <?php endif; ?>
            </p>

        </div>
    </section>

    <!-- Funcionalidades -->
    <main class="container conteudo conteudo-home">

        <div class="mb-4">
            <h2 class="secao-titulo">Seu painel</h2>

            <p class="text-secondary">
                Escolha uma funcionalidade para continuar.
            </p>
        </div>

        <div class="row g-4">

            <?php if ($perfil === 'cliente'): ?>

                <!-- Catálogo -->
                <div class="col-12 col-md-6">
                    <div class="card-funcionalidade">

                        <div class="icone-card">
                            <i class="bi bi-grid"></i>
                        </div>

                        <h3>Catálogo de atividades</h3>

                        <p class="descricao">
                            Explore as atividades disponíveis,
                            consulte preços e conheça as modalidades.
                        </p>

                        <a href="<?= htmlspecialchars(rota('catalogo')) ?>"
                           class="btn-acessar">
                            Acessar catálogo
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>

                <!-- Solicitações -->
                <div class="col-12 col-md-6">
                    <div class="card-funcionalidade">

                        <div class="icone-card">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                        <h3>Minhas solicitações</h3>

                        <p class="descricao">
                            Consulte suas solicitações e acompanhe
                            os respectivos status.
                        </p>

                        <a href="<?= htmlspecialchars(rota('minhas_solicitacoes')) ?>"
                           class="btn-acessar">
                            Ver solicitações
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>

            <?php elseif ($perfil === 'admin'): ?>

                <!-- Gerenciar itens -->
                <div class="col-12 col-md-6">
                    <div class="card-funcionalidade">

                        <div class="icone-card">
                            <i class="bi bi-gear"></i>
                        </div>

                        <h3>Gerenciar atividades</h3>

                        <p class="descricao">
                            Cadastre, consulte, edite e exclua
                            as atividades disponíveis.
                        </p>

                        <a href="<?= htmlspecialchars(rota('itens')) ?>"
                           class="btn-acessar">
                            Gerenciar itens
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>

                <!-- Gerenciar solicitações -->
                <div class="col-12 col-md-6">
                    <div class="card-funcionalidade">

                        <div class="icone-card">
                            <i class="bi bi-clipboard-data"></i>
                        </div>

                        <h3>Gerenciar solicitações</h3>

                        <p class="descricao">
                            Visualize as solicitações dos clientes
                            e atualize seus status.
                        </p>

                        <a href="<?= htmlspecialchars(rota('solicitacoes')) ?>"
                           class="btn-acessar">
                            Ver solicitações
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>

            <?php endif; ?>

        </div>

    </main>

    <!-- Rodapé -->
    <footer class="container text-center rodape">
        <p class="mb-0">
            Fitness Hub &copy; <?= date('Y') ?>.
            Todos os direitos reservados.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>