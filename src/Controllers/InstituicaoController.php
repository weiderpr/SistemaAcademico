<?php
namespace Controllers;

use Models\Instituicao;

class InstituicaoController extends Controller {

    public function index() {
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel'] !== 'admin') {
            $_SESSION['erro'] = 'Acesso negado. Apenas administradores podem gerenciar a instituição.';
            $this->redirect('dashboard/index');
        }

        $id = $_SESSION['instituicao_id'];
        $instituicao = Instituicao::getById($id);

        $this->render('instituicao/index', [
            'instituicao' => $instituicao,
            'title' => 'Configurar Instituição'
        ]);
    }

    public function salvar() {
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel'] !== 'admin') {
            $this->redirect('login/index');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['instituicao_id'];
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
            $cnpj = filter_input(INPUT_POST, 'cnpj', FILTER_SANITIZE_STRING);
            $endereco = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_STRING);

            $logotipo_path = null;

            // Upload de Logotipo Simples
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
                $allowed = ['jpg','jpeg','png','webp'];
                
                if (in_array(strtolower($ext), $allowed)) {
                    $uploadDir = __DIR__ . '/../../public/uploads/';
                    $fileName = 'logo_' . $id . '_' . time() . '.' . $ext;
                    
                    if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . $fileName)) {
                        $logotipo_path = '/public/uploads/' . $fileName;
                    }
                } else {
                    $_SESSION['erro'] = 'Apenas imagens JPG, PNG ou WEBP são permitidas para o logo.';
                    $this->redirect('instituicao/index');
                }
            }

            if (Instituicao::update($id, $nome, $endereco, $cnpj, $logotipo_path)) {
                $_SESSION['mensagem'] = 'Dados da instituição atualizados com sucesso.';
            } else {
                $_SESSION['erro'] = 'Erro ao atualizar dados.';
            }

            $this->redirect('instituicao/index');
        }
    }
}
