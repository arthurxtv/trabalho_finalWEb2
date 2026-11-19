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

        $csrf = $_SESSION['csrf_cadastro'] ??= bin2hex(random_bytes(32));

        $this->render('cadastro', compact('erros', 'campos', 'sucesso', 'csrf'));
    }

    public function registrar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('cadastro');
        }

        $csrf = (string) filter_input(INPUT_POST, 'csrf');
        if (!isset($_SESSION['csrf_cadastro']) || !hash_equals($_SESSION['csrf_cadastro'], $csrf)) {
            $_SESSION['erros_cadastro'] = ['Abra o formulário de cadastro e tente novamente.'];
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
        } elseif (strlen($senha) > 72 || str_contains($senha, "\0")) {
            $erros[] = 'Informe uma senha válida de até 72 bytes.';
        }

        if ($erros === []) {
            try {
                if ($this->usuarioModel->buscarPorEmail($email)) {
                    $erros[] = 'Este e-mail já está cadastrado.';
                } else {
                    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                    $this->usuarioModel->cadastrar($nome, $email, $senhaHash, 'cliente');

                    unset($_SESSION['csrf_cadastro']);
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
}