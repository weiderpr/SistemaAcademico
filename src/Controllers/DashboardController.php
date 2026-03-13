<?php
namespace Controllers;

class DashboardController extends Controller {
    
    public function index() {
        if (!isset($_SESSION['usuario_id'])) {
            $this->redirect('login/index');
        }

        // Recuperar dados rápidos baseados no perfil se necessário
        $dados = [
            'papel' => $_SESSION['usuario_papel'],
            'nome' => $_SESSION['usuario_nome']
        ];

        $this->render('dashboard/index', $dados);
    }
}
