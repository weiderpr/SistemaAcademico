<?php
namespace Controllers;

use Models\Serie;
use Models\Curso;

class SerieController extends Controller {

    private function verifyAccess() {
        if (!isset($_SESSION['usuario_id']) || !in_array($_SESSION['usuario_papel'], ['admin', 'coordenador', 'coordenador_pedagogico'])) {
            $_SESSION['erro'] = 'Acesso negado às Séries/Turmas.';
            $this->redirect('dashboard/index');
        }
    }

    public function index() {
        $this->verifyAccess();
        $instituicao_id = $_SESSION['instituicao_id'];
        
        $series = Serie::getAllByInstituicao($instituicao_id);

        $this->render('serie/index', [
            'series' => $series,
            'title' => 'Gestão de Séries'
        ]);
    }

    public function form() {
        $this->verifyAccess();
        $instituicao_id = $_SESSION['instituicao_id'];
        
        // Cursos para popular o select
        $cursos = Curso::getAllByInstituicao($instituicao_id);

        $this->render('serie/form', [
            'cursos' => $cursos,
            'title' => 'Nova Série'
        ]);
    }

    public function salvar() {
        $this->verifyAccess();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $instituicao_id = $_SESSION['instituicao_id'];
            
            $curso_id = filter_input(INPUT_POST, 'curso_id', FILTER_SANITIZE_NUMBER_INT);
            $ano = filter_input(INPUT_POST, 'ano', FILTER_SANITIZE_NUMBER_INT);

            if (!$curso_id || !$ano) {
                $_SESSION['erro'] = 'Preencha todos os campos obrigatórios.';
                $this->redirect('serie/form');
            }

            if (Serie::create($instituicao_id, $curso_id, $ano)) {
                $_SESSION['mensagem'] = 'Série criada com sucesso. Alunos já podem ser matriculados.';
            } else {
                $_SESSION['erro'] = 'Erro ao criar a série.';
            }
            
            $this->redirect('serie/index');
        }
    }

    public function encerrar($id) {
        $this->verifyAccess();
        $instituicao_id = $_SESSION['instituicao_id'];
        
        // Pela regra de negócio, a série finalizada fica apenas para consulta de histórico
        if (Serie::changeStatus($id, $instituicao_id, 'finalizada')) {
            $_SESSION['mensagem'] = 'Série encerrada com sucesso. Os registros de alunos vinculados a ela se tornaram histórico definitivo.';
        } else {
            $_SESSION['erro'] = 'Erro ao encerrar a série.';
        }
        
        $this->redirect('serie/index');
    }
}
