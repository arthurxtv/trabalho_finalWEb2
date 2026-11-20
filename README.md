# Integração da autenticação

Para integrar a autenticação, o `index.php` deve iniciar a sessão e encaminhar as ações abaixo para o `UsuarioController`, que recebe a conexão `$pdo` no construtor.

| Ação | Requisição | Método |
| --- | --- | --- |
| `cadastro` | GET | `cadastro()` |
| `registrar` | POST | `registrar()` |
| `login` | GET | `login()` |
| `autenticar` | POST | `autenticar()` |
| `home` | GET | `home()` |
| `logout` | POST | `logout()` |

O login grava `usuario_id`, `usuario_nome` e `usuario_perfil` na sessão. O perfil vem da coluna `tipo` do banco. O cadastro atribui o perfil `cliente`.

## Permissões

- O catálogo e os detalhes dos itens ficam abertos aos visitantes.
- As ações de administração de itens começam com `$this->exigirPerfil('admin');`.
- As ações de criar, consultar e cancelar solicitações próprias começam com `$this->exigirPerfil('cliente');` e usam `$_SESSION['usuario_id']` para identificar o cliente.

O visitante que tenta acessar uma ação protegida é redirecionado para `index.php?acao=login`. Um usuário logado com o perfil errado recebe HTTP 403.
