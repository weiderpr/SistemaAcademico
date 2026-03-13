<?php
namespace Controllers;

use Models\Usuario;

class LoginController extends Controller {

    public function index() {
        // Se já estiver logado, manda para o dashboard
        if (isset($_SESSION['usuario_id'])) {
            $this->redirect('dashboard/index');
        }
        
        // Exibe a tela de login. Informamos hideLayout para tela cheia
        $this->render('login/index', [
            'hideLayout' => true,
            'title' => 'Entrar'
        ]);
    }

    public function auth() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $senha = $_POST['senha'] ?? '';

            if (!$email || empty($senha)) {
                $_SESSION['erro'] = 'Por favor, preencha todos os campos corretamente.';
                $this->redirect('login/index');
            }

            $usuario = Usuario::authenticar($email, $senha);

            if ($usuario) {
                // Configura a sessão
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_papel'] = $usuario['papel'];
                $_SESSION['instituicao_id'] = $usuario['instituicao_id'];
                
                $_SESSION['mensagem'] = 'Bem-vindo de volta, ' . htmlspecialchars($usuario['nome']) . '!';
                $this->redirect('dashboard/index');
            } else {
                $_SESSION['erro'] = 'E-mail ou senha inválidos.';
                $this->redirect('login/index');
            }
        } else {
            // Se não for POST, redireciona pro index
            $this->redirect('login/index');
        }
    }

    public function logout() {
        // Destrói todas as variáveis de sessão
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        
        // Inicia novamente apenas para setar a mensagem de logout
        session_start();
        $_SESSION['mensagem'] = 'Você saiu do sistema com sucesso.';
        $this->redirect('login/index');
    }
}
