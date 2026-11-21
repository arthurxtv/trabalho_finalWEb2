<?php
$nomeExibicao = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
$perfilExibicao = htmlspecialchars($perfil, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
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

    <style>
        :root {
            --verde-escuro: #17231D;
            --verde-principal: #B9F36A;
            --verde-hover: #A5DF55;
            --fundo: #F4F6F1;
            --texto: #25332A;
            --cinza: #788279;
        }

        body {
            background-color: var(--fundo);
            color: var(--texto);
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
        }

        .navbar-fitness {
            background-color: var(--verde-escuro);
        }

        .marca {
            color: var(--verde-principal);
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .marca:hover {
            color: var(--verde-principal);
        }

        .btn-sair {
            border: 1px solid rgba(255,255,255,.5);
            color: white;
            border-radius: 50px;
            padding: 8px 20px;
        }

        .btn-sair:hover {
            background-color: var(--verde-principal);
            border-color: var(--verde-principal);
            color: var(--verde-escuro);
        }

        .hero {
            background-color: var(--verde-escuro);
            color: white;
            border-radius: 0 0 30px 30px;
            padding: 55px 0 50px;
        }

        .hero h1 {
            font-weight: 800;
            letter-spacing: -1px;
        }

        .destaque {
            color: var(--verde-principal);
        }

        .perfil-badge {
            display: inline-block;
            background-color: rgba(185, 243, 106, .15);
            color: var(--verde-principal);
            border: 1px solid rgba(185, 243, 106, .4);
            border-radius: 50px;
            padding: 7px 15px;
            font-size: .85rem;
            text-transform: capitalize;
        }

        .conteudo {
            margin-top: 0;
            padding-top: 40px;
            padding-bottom: 60px;
        }

        .secao-titulo {
            font-weight: 800;
            color: var(--verde-escuro);
        }

        .card-funcionalidade {
            background: white;
            border: none;
            border-radius: 20px;
            padding: 28px;
            height: 100%;
            box-shadow: 0 5px 25px rgba(23, 35, 29, .06);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .card-funcionalidade:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(23, 35, 29, .12);
        }

        .icone-card {
            width: 58px;
            height: 58px;
            background-color: #EDF7DF;
            color: #426C22;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            margin-bottom: 22px;
        }

        .card-funcionalidade h3 {
            font-size: 1.2rem;
            font-weight: 750;
            color: var(--verde-escuro);
        }

        .card-funcionalidade p {
            color: var(--cinza);
            font-size: .95rem;
            min-height: 48px;
        }

        .btn-acessar {
            background-color: var(--verde-principal);
            color: var(--verde-escuro);
            border: none;
            border-radius: 50px;
            font-weight: 700;
            padding: 10px 20px;
            text-decoration: none;
            display: inline-block;
            transition: background-color .2s ease;
        }

        .btn-acessar:hover {
            background-color: var(--verde-hover);
            color: var(--verde-escuro);
        }

        .rodape {
            color: var(--cinza);
            font-size: .85rem;
            padding: 20px 0;
        }

        @media (max-width: 576px) {
            .hero {
                padding: 40px 0 40px;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .card-funcionalidade {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

    <!-- Cabeçalho -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-fitness">
        <div class="container py-2">

            <a class="navbar-brand marca" href="index.php?acao=home">
                <i class="bi bi-activity"></i>
                FITNESS HUB
            </a>

            <form method="post" action="index.php?acao=logout">
                <button type="submit" class="btn btn-sair">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Sair
                </button>
            </form>

        </div>
    </nav>

    <!-- Boas-vindas -->
    <section class="hero">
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
    <main class="container conteudo">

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

                        <p>
                            Explore as atividades disponíveis,
                            consulte preços e conheça as modalidades.
                        </p>

                        <a href="index.php?acao=catalogo"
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

                        <p>
                            Consulte suas solicitações e acompanhe
                            os respectivos status.
                        </p>

                        <a href="index.php?acao=minhas_solicitacoes"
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

                        <p>
                            Cadastre, consulte, edite e exclua
                            as atividades disponíveis.
                        </p>

                        <a href="index.php?acao=itens"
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

                        <p>
                            Visualize as solicitações dos clientes
                            e atualize seus status.
                        </p>

                        <a href="index.php?acao=solicitacoes"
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