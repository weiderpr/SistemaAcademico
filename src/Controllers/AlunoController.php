<?php
namespace Controllers;

use Models\Aluno;
use Models\Serie;
use PhpOffice\PhpSpreadsheet\IOFactory;

class AlunoController extends Controller {

    public function index() {
        if (!isset($_SESSION['usuario_id'])) {
            $this->redirect('login/index');
        }

        $instituicao_id = $_SESSION['instituicao_id'];
        $alunos = Aluno::getAllByInstituicao($instituicao_id);

        $this->render('aluno/index', [
            'alunos' => $alunos,
            'title' => 'Gestão de Alunos'
        ]);
    }

    public function ficha($id) {
        if (!isset($_SESSION['usuario_id'])) {
            $this->redirect('login/index');
        }

        $aluno = Aluno::getById($id);
        if (!$aluno) {
            $_SESSION['erro'] = 'Aluno não encontrado.';
            $this->redirect('aluno/index');
        }

        $this->render('aluno/ficha', [
            'aluno' => $aluno,
            'title' => 'Ficha do Aluno: ' . $aluno['nome']
        ]);
    }

    public function form($id = null) {
        if (!isset($_SESSION['usuario_id'])) {
            $this->redirect('login/index');
        }

        $instituicao_id = $_SESSION['instituicao_id'];
        $aluno = null;
        
        if ($id) {
            $aluno = Aluno::getById($id);
        }

        // Buscar séries abertas para permitir matrícula imediata
        $todasSeries = Serie::getAllByInstituicao($instituicao_id);
        $seriesAbertas = array_filter($todasSeries, function($s) {
            return $s['status'] === 'aberta';
        });

        $this->render('aluno/form', [
            'aluno' => $aluno,
            'seriesAbertas' => $seriesAbertas,
            'title' => $id ? 'Editar Aluno' : 'Novo Cadastro'
        ]);
    }

    public function salvar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
            $matricula = filter_input(INPUT_POST, 'matricula', FILTER_SANITIZE_STRING);
            $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING);
            $endereco = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_STRING);
            $serie_id = filter_input(INPUT_POST, 'serie_id', FILTER_SANITIZE_NUMBER_INT); // Opcional no form
            
            if (!$matricula || trim($nome) === '') {
                $_SESSION['erro'] = 'Matrícula e Nome são obrigatórios.';
                $this->redirect($id ? 'aluno/form/' . $id : 'aluno/form');
                return;
            }

            // Tratamento da foto
            $foto_path = null;
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                $allowed = ['jpg','jpeg','png','webp'];
                
                if (in_array(strtolower($ext), $allowed)) {
                    $uploadDir = __DIR__ . '/../../public/uploads/';
                    $fileName = 'aluno_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    
                    if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $fileName)) {
                        $foto_path = '/public/uploads/' . $fileName;
                    }
                }
            }

            try {
                if ($id) {
                    Aluno::update($id, $matricula, $nome, $email, $telefone, $endereco, $foto_path);
                    $aluno_id = $id;
                    $msg = 'Aluno atualizado com sucesso.';
                } else {
                    $aluno_id = Aluno::create($matricula, $nome, $email, $telefone, $endereco, $foto_path);
                    $msg = 'Aluno cadastrado com sucesso.';
                }

                // Se selecionou uma série aberta no form, vincula a ele
                if ($aluno_id && $serie_id) {
                    Aluno::vincularSerie($aluno_id, $serie_id);
                    $msg .= ' E matriculado na série selecionada.';
                }

                $_SESSION['mensagem'] = $msg;
                $this->redirect('aluno/ficha/' . $aluno_id);

            } catch (\PDOException $e) {
                // Muito possivelmente erro de UK na matrícula
                $_SESSION['erro'] = 'Erro ao salvar. Verifique se a matrícula já não está em uso por outro aluno.';
                $this->redirect($id ? 'aluno/form/' . $id : 'aluno/form');
            }
        }
    }

    /**
     * IMPORTAÇÃO EM BLOCO VIA EXCEL
     */
    public function import() {
        $instituicao_id = $_SESSION['instituicao_id'];
        $todasSeries = Serie::getAllByInstituicao($instituicao_id);
        $seriesAbertas = array_filter($todasSeries, function($s) {
            return $s['status'] === 'aberta';
        });

        $this->render('aluno/import', [
            'seriesAbertas' => $seriesAbertas,
            'title' => 'Importação de Alunos'
        ]);
    }

    public function processImport() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $serie_id = filter_input(INPUT_POST, 'serie_id', FILTER_SANITIZE_NUMBER_INT);
            
            if (!$serie_id || !isset($_FILES['arquivo_excel']) || $_FILES['arquivo_excel']['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['erro'] = 'Arquivo e Série de destino são obrigatórios.';
                $this->redirect('aluno/import');
            }

            $arquivoTemp = $_FILES['arquivo_excel']['tmp_name'];
            $ext = pathinfo($_FILES['arquivo_excel']['name'], PATHINFO_EXTENSION);
            
            if (!in_array(strtolower($ext), ['xlsx', 'xls', 'csv'])) {
                $_SESSION['erro'] = 'Formato inválido. Use .xlsx, .xls ou .csv.';
                $this->redirect('aluno/import');
            }

            try {
                // Carrega a planilha via PhpSpreadsheet
                $spreadsheet = IOFactory::load($arquivoTemp);
                $planilha = $spreadsheet->getActiveSheet();
                
                // Assume que as colunas são estritas: A = Matrícula, B = Nome
                $linhas = $planilha->toArray(null, true, true, true);
                
                $adicionados = 0;
                $vinculados = 0;
                $erros = 0;

                // Pula a linha 1 (cabeçalho)
                foreach ($linhas as $i => $linha) {
                    if ($i === 1) continue; 

                    $matricula = trim($linha['A']);
                    $nome = trim($linha['B']);

                    if (empty($matricula) || empty($nome)) {
                        continue; // Pula linha vazia/incompleta
                    }

                    // Verifica se já existe
                    $id_existente = Aluno::getByMatricula($matricula);

                    if (!$id_existente) {
                        // Cria novo
                        $id_novo = Aluno::create($matricula, $nome);
                        if ($id_novo) {
                            $adicionados++;
                            Aluno::vincularSerie($id_novo, $serie_id);
                            $vinculados++;
                        } else {
                            $erros++;
                        }
                    } else {
                        // Apenas vincula à turma especificada
                        if(Aluno::vincularSerie($id_existente, $serie_id)) {
                             $vinculados++;
                        }
                    }
                }

                $_SESSION['mensagem'] = "Importação concluída: $adicionados novos alunos cadastrados. $vinculados novas matrículas geradas na turma.";
                if ($erros > 0) $_SESSION['erro'] = "$erros linhas falharam ao tentar inserir.";
                
                $this->redirect('aluno/index');

            } catch (\Exception $e) {
                $_SESSION['erro'] = 'Erro crítico ao ler o arquivo: ' . $e->getMessage();
                $this->redirect('aluno/import');
            }
        }
    }
}
