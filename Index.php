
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

// Identificar ação solicitada
$acao = $_GET['acao'] ?? 'login';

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

    default:
        http_response_code(404);
        echo 'Página não encontrada.';
        break;
}
