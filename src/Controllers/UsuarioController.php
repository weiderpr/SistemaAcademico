<?php
namespace Controllers;

use Models\Usuario;
use Models\Curso;

class UsuarioController extends Controller {

    private function verifyAdminAccess() {
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel'] !== 'admin') {
            $_SESSION['erro'] = 'Acesso negado. Apenas administradores podem gerenciar usuários.';
            $this->redirect('dashboard/index');
        }
    }

    public function index() {
        $this->verifyAdminAccess();
        $instituicao_id = $_SESSION['instituicao_id'];
        
        $usuarios = Usuario::getAllByInstituicao($instituicao_id);

        // Mapeamentos humanizados de papeis
        $papeisLabels = [
            'admin' => 'Administrador',
            'coordenador' => 'Coordenador Padrão',
            'coordenador_pedagogico' => 'Coord. Pedagógico',
            'psicologo' => 'Psicólogo',
            'assistente_social' => 'Assistente Social',
            'pedagogo' => 'Pedagogo',
            'professor' => 'Professor'
        ];

        $this->render('usuario/index', [
            'usuarios' => $usuarios,
            'papeisLabels' => $papeisLabels,
            'title' => 'Gestão de Usuários'
        ]);
    }

    public function form($id = null) {
        $this->verifyAdminAccess();
        $instituicao_id = $_SESSION['instituicao_id'];
        
        $usuario = null;
        if ($id) {
            $usuario = Usuario::findById($id, $instituicao_id);
            if (!$usuario) {
                $_SESSION['erro'] = 'Usuário não encontrado.';
                $this->redirect('usuario/index');
            }
        }

        // Buscar todos os cursos para permitir a vinculação
        $cursos = Curso::getAllByInstituicao($instituicao_id);

        $papeisPossiveis = [
            'admin' => 'Administrador Geral',
            'coordenador' => 'Coordenador de Curso',
            'coordenador_pedagogico' => 'Coordenador Pedagógico',
            'psicologo' => 'Psicólogo Institucional',
            'assistente_social' => 'Assistente Social',
            'pedagogo' => 'Pedagogo',
            'professor' => 'Professor'
        ];

        $this->render('usuario/form', [
            'usuario' => $usuario,
            'cursos' => $cursos,
            'papeis' => $papeisPossiveis,
            'title' => $id ? 'Editar Usuário' : 'Novo Usuário'
        ]);
    }

    public function salvar() {
        $this->verifyAdminAccess();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $instituicao_id = $_SESSION['instituicao_id'];
            
            $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $papel = filter_input(INPUT_POST, 'papel', FILTER_SANITIZE_STRING);
            $senha = $_POST['senha'] ?? '';
            
            // Array com os IDs dos cursos que esta pessoa tem acesso
            $cursosAcesso = $_POST['cursos_acesso'] ?? [];

            if (!$email) {
                $_SESSION['erro'] = 'E-mail inválido.';
                $this->redirect($id ? 'usuario/form/' . $id : 'usuario/form');
            }

            try {
                if ($id) {
                    Usuario::update($id, $instituicao_id, $nome, $email, $papel, empty($senha) ? null : $senha);
                    $usuario_id = $id;
                    $msg = "Usuário atualizado com sucesso.";
                } else {
                    if (empty($senha)) {
                        $_SESSION['erro'] = 'A senha é obrigatória para novos usuários.';
                        $this->redirect('usuario/form');
                    }
                    $usuario_id = Usuario::create($instituicao_id, $nome, $email, $senha, $papel);
                    $msg = "Usuário criado com sucesso.";
                }
                
                // Se for admin, não precisa vincular a cursos específicos pois vê todos (Regra de Negócio)
                // Caso contrário, sincroniza os cursos selecionados
                if ($usuario_id) {
                    if ($papel !== 'admin') {
                        Usuario::syncCursos($usuario_id, $cursosAcesso);
                    } else {
                        // Admins têm acesso irrestrito, limpamos a tabela p/ o admin pra manter higiene base
                        Usuario::syncCursos($usuario_id, []);
                    }
                }

                $_SESSION['mensagem'] = $msg;
            } catch (\Exception $e) {
                // Em caso de email duplicado pelo UNIQUE no BD
                $_SESSION['erro'] = 'Não foi possível salvar os dados. Verifique se o e-mail já não está em uso.';
            }

            $this->redirect('usuario/index');
        }
    }
}
