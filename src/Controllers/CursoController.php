<?php
namespace Controllers;

use Models\Curso;
// Precisaremos da model de usuario no futuro para listar os possiveis coordenadores.
// use Models\Usuario; 

class CursoController extends Controller {

    private function verifyAccess() {
        if (!isset($_SESSION['usuario_id']) || !in_array($_SESSION['usuario_papel'], ['admin', 'coordenador', 'coordenador_pedagogico'])) {
            $_SESSION['erro'] = 'Acesso negado aos cursos.';
            $this->redirect('dashboard/index');
        }
    }

    public function index() {
        $this->verifyAccess();
        $instituicao_id = $_SESSION['instituicao_id'];
        
        $cursos = Curso::getAllByInstituicao($instituicao_id);

        $this->render('curso/index', [
            'cursos' => $cursos,
            'title' => 'Cursos'
        ]);
    }

    public function form($id = null) {
        $this->verifyAccess();
        $instituicao_id = $_SESSION['instituicao_id'];
        
        $curso = null;
        if ($id) {
            $curso = Curso::getById($id, $instituicao_id);
            if (!$curso) {
                $_SESSION['erro'] = 'Curso não encontrado.';
                $this->redirect('curso/index');
            }
        }

        // TODO: Na proxima task quando Usuarios estiver pronto, puxar lista de possiveis coordenadores
        $usuarios = []; // Usuario::getAllByInstituicao($instituicao_id);

        $this->render('curso/form', [
            'curso' => $curso,
            'usuarios' => $usuarios,
            'title' => $id ? 'Editar Curso' : 'Novo Curso'
        ]);
    }

    public function salvar() {
        $this->verifyAccess();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $instituicao_id = $_SESSION['instituicao_id'];
            
            $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
            $periodo = filter_input(INPUT_POST, 'periodo_funcionamento', FILTER_SANITIZE_STRING);
            $bimestres = filter_input(INPUT_POST, 'qtd_bimestres', FILTER_SANITIZE_NUMBER_INT);
            $nota_max = filter_input(INPUT_POST, 'nota_maxima', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $nota_media = filter_input(INPUT_POST, 'nota_media', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            
            $coord_id = filter_input(INPUT_POST, 'coordenador_id', FILTER_SANITIZE_NUMBER_INT);
            $sub_coord_id = filter_input(INPUT_POST, 'sub_coordenador_id', FILTER_SANITIZE_NUMBER_INT);

            if ($id) {
                $sucesso = Curso::update($id, $instituicao_id, $nome, $periodo, $bimestres, $nota_max, $nota_media, $coord_id, $sub_coord_id);
                $msg = 'Curso atualizado com sucesso.';
            } else {
                $sucesso = Curso::create($instituicao_id, $nome, $periodo, $bimestres, $nota_max, $nota_media, $coord_id, $sub_coord_id);
                $msg = 'Curso criado com sucesso.';
            }

            if ($sucesso) {
                $_SESSION['mensagem'] = $msg;
            } else {
                $_SESSION['erro'] = 'Erro ao salvar curso.';
            }
            
            $this->redirect('curso/index');
        }
    }
}
