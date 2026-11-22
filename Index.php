<?php

session_start();

define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/');

define('REESCRITA', !empty($_SERVER['REWRITE_ON']) || !empty($_SERVER['REDIRECT_REWRITE_ON']));

define('ROTAS', [
    'catalogo' => 'catalogo',
    'login' => 'login',
    'autenticar' => 'autenticar',
    'cadastro' => 'cadastro',
    'registrar' => 'registrar',
    'home' => 'home',
    'logout' => 'logout',
    'itens' => 'itens',
    'itens/novo' => 'novo_item',
    'itens/editar' => 'editar_item',
    'itens/salvar' => 'salvar_item',
    'itens/excluir' => 'excluir_item',
    'itens/detalhes' => 'detalhes_item',
    'solicitacoes' => 'solicitacoes',
    'solicitacoes/solicitar' => 'solicitar_item',
    'solicitacoes/cancelar' => 'cancelar_solicitacao',
    'solicitacoes/status' => 'alterar_status_solicitacao',
    'minhas-solicitacoes' => 'minhas_solicitacoes'
]);

function rota(string $acao, ?int $id = null): string
{
    $caminho = array_search($acao, ROTAS, true);

    if (REESCRITA && $caminho !== false) {
        return $caminho . ($id !== null ? '/' . $id : '');
    }

    return 'index.php?acao=' . $acao . ($id !== null ? '&id=' . $id : '');
}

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
$acao = $_GET['acao'] ?? null;

if ($acao === null && isset($_GET['url'])) {
    $partes = explode('/', trim($_GET['url'], '/'));

    if (count($partes) > 1 && ctype_digit(end($partes))) {
        $_GET['id'] = array_pop($partes);
    }

    $acao = ROTAS[implode('/', $partes)] ?? 'inexistente';
}

$acao = $acao ?? 'catalogo';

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
