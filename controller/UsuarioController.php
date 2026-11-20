<?php

class UsuarioController extends Controller
{
    private UsuarioModel $usuarioModel;

    public function __construct(PDO $pdo)
    {
        $this->usuarioModel = new UsuarioModel($pdo);
    }

    public function cadastro(): void
    {
        $erros = $_SESSION['erros_cadastro'] ?? [];
        $campos = $_SESSION['campos_cadastro'] ?? [];
        $sucesso = $_SESSION['sucesso_cadastro'] ?? '';
        unset($_SESSION['erros_cadastro'], $_SESSION['campos_cadastro'], $_SESSION['sucesso_cadastro']);

        $this->render('cadastro', [
            'erros' => $erros,
            'campos' => $campos,
            'sucesso' => $sucesso,
        ]);
    }

    public function registrar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('cadastro');
        }

        $nome = trim((string) filter_input(INPUT_POST, 'nome'));
        $email = trim((string) filter_input(INPUT_POST, 'email'));
        $senha = (string) filter_input(INPUT_POST, 'senha');
        $confirmacao = (string) filter_input(INPUT_POST, 'confirmar_senha');

        $erros = [];

        if ($nome === '' || $email === '' || $senha === '' || $confirmacao === '') {
            $erros[] = 'Preencha todos os campos.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'Informe um e-mail válido.';
        } elseif ($senha !== $confirmacao) {
            $erros[] = 'As senhas devem ser iguais.';
        } elseif (strlen($senha) > 72 || strpos($senha, "\0") !== false) {
            $erros[] = 'Informe uma senha válida de até 72 bytes.';
        }

        if ($erros === []) {
            try {
                if ($this->usuarioModel->buscarPorEmail($email)) {
                    $erros[] = 'Este e-mail já está cadastrado.';
                } else {
                    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                    $this->usuarioModel->cadastrar($nome, $email, $senhaHash, 'cliente');

                    $_SESSION['sucesso_cadastro'] = 'Cadastro realizado. Você já pode entrar.';
                    $this->redirecionar('cadastro');
                }
            } catch (PDOException $e) {
                $erros[] = 'Não foi possível concluir o cadastro.';
            }
        }

        $_SESSION['erros_cadastro'] = $erros;
        $_SESSION['campos_cadastro'] = ['nome' => $nome, 'email' => $email];
        $this->redirecionar('cadastro');
    }

    public function login(): void
    {
        $erro = $_SESSION['erro_login'] ?? '';
        $email = $_SESSION['email_login'] ?? '';
        unset($_SESSION['erro_login'], $_SESSION['email_login']);

        $this->render('login', [
            'erro' => $erro,
            'email' => $email,
        ]);
    }

    public function autenticar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('login');
        }

        $email = trim((string) filter_input(INPUT_POST, 'email'));
        $senha = (string) filter_input(INPUT_POST, 'senha');

        if (
            filter_var($email, FILTER_VALIDATE_EMAIL)
            && $senha !== ''
            && strlen($senha) <= 72
            && strpos($senha, "\0") === false
        ) {
            try {
                $usuario = $this->usuarioModel->autenticar($email, $senha);

                if (
                    $usuario
                    && ($usuario['tipo'] === 'cliente' || $usuario['tipo'] === 'admin')
                    && session_regenerate_id(true)
                ) {
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    $_SESSION['usuario_perfil'] = $usuario['tipo'];

                    $this->redirecionar('home');
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
            }
        }

        $_SESSION['erro_login'] = 'Não foi possível entrar. Confira o e-mail e a senha.';
        $_SESSION['email_login'] = $email;
        $this->redirecionar('login');
    }

    public function home(): void
    {
        $this->exigirLogin();

        $this->render('home', [
            'nome' => $_SESSION['usuario_nome'],
            'perfil' => $_SESSION['usuario_perfil'],
        ]);
    }

    public function logout(): void
    {
        $this->exigirLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('home');
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 3600,
                $cookie['path'],
                $cookie['domain'],
                $cookie['secure'],
                $cookie['httponly']
            );
        }
        session_destroy();

        $this->redirecionar('login');
    }
}
