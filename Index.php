<?php

session_start();

// Conexão com o banco
require_once __DIR__ . '/config/conexao.php';

spl_autoload_register(function ($classe) {

    $diretorios = [
        __DIR__ . '/controller/',
        __DIR__ . '/model/'
    ];

    foreach ($diretorios as $diretorio) {
        $arquivo = $diretorio . $classe . '.php';

        if (file_exists($arquivo)) {
            require_once $arquivo;
            return;
        }
    }
});

$usuarioController = new UsuarioController($pdo);
$itemController = new ItemController($pdo);
$solicitacaoController = new SolicitacaoController($pdo);


// Identificar ação solicitada
$acao = $_GET['acao'] ?? 'catalogo';

// Definição de rotas
switch ($acao) {

    case 'login':
        $usuarioController->login();
        break;

    case 'autenticar':
        $usuarioController->autenticar();
        break;

    case 'cadastro':
        $usuarioController->cadastro();
        break;

    case 'registrar':
        $usuarioController->registrar();
        break;

    case 'home':
        $usuarioController->home();
        break;

    case 'logout':
        $usuarioController->logout();
        break;

    case 'itens':
        $itemController->listar();
        break;

    case 'novo_item':
        $itemController->formulario();
        break;

    case 'editar_item':
        $itemController->editar();
        break;

    case 'salvar_item':
        $itemController->salvar();
        break;

    case 'excluir_item':
        $itemController->excluir();
        break; 
        
    case 'catalogo':
        $itemController->catalogo();
        break;

    case 'detalhes_item':
        $itemController->detalhes();
        break;

    case 'solicitar_item':
        $solicitacaoController->solicitar();
        break;

    case 'minhas_solicitacoes':
        $solicitacaoController->minhasSolicitacoes();
        break;

    case 'cancelar_solicitacao':
        $solicitacaoController->cancelar();
        break;

    case 'solicitacoes':
        $solicitacaoController->listarTodas();
        break;

    case 'alterar_status_solicitacao':
        $solicitacaoController->alterarStatus();
        break;

    default:
        http_response_code(404);
        echo 'Página não encontrada.';
        break;
}