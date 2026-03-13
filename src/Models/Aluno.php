<?php
namespace Models;

use Database;
use PDO;

class Aluno {

    /**
     * Retorna a listagem de todos os alunos de uma instituição.
     * Como alunos não têm fk_instituicao diretamente, nós juntamos pelo histórico da série.
     */
    public static function getAllByInstituicao($instituicao_id) {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            SELECT DISTINCT a.* 
            FROM alunos a
            JOIN aluno_serie aser ON a.id = aser.aluno_id
            JOIN series s ON aser.serie_id = s.id
            WHERE s.instituicao_id = :inst_id
            ORDER BY a.nome ASC
        ');
        $stmt->bindParam(':inst_id', $instituicao_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getById($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM alunos WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $aluno = $stmt->fetch();
        if ($aluno) {
            $aluno['historico'] = self::getHistoricoSeries($id);
        }
        return $aluno;
    }

    public static function getByMatricula($matricula) {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT id FROM alunos WHERE matricula = :matricula LIMIT 1');
        $stmt->bindParam(':matricula', $matricula);
        $stmt->execute();
        return $stmt->fetchColumn(); // Retorna o ID ou falso
    }

    /**
     * Retorna o histórico de séries do aluno, 
     * separando a "Atual" (status=aberta) das "Finalizadas".
     */
    public static function getHistoricoSeries($aluno_id) {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            SELECT s.*, c.nome as curso_nome, aser.data_vinculo
            FROM series s
            JOIN aluno_serie aser ON s.id = aser.serie_id
            JOIN cursos c ON s.curso_id = c.id
            WHERE aser.aluno_id = :aluno_id
            ORDER BY s.ano DESC, aser.data_vinculo DESC
        ');
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function create($matricula, $nome, $email = null, $telefone = null, $endereco = null, $foto_path = null) {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            INSERT INTO alunos (matricula, nome, email, telefone, endereco, foto_path) 
            VALUES (:mat, :nome, :email, :tel, :end, :foto)
        ');
        $stmt->bindParam(':mat', $matricula);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':tel', $telefone);
        $stmt->bindParam(':end', $endereco);
        $stmt->bindParam(':foto', $foto_path);
        
        if ($stmt->execute()) {
            return $db->lastInsertId();
        }
        return false;
    }

    public static function update($id, $matricula, $nome, $email, $telefone, $endereco, $foto_path = null) {
        $db = Database::getConnection();
        
        if ($foto_path) {
            $stmt = $db->prepare('UPDATE alunos SET matricula=:mat, nome=:nome, email=:email, telefone=:tel, endereco=:end, foto_path=:foto WHERE id=:id');
            $stmt->bindParam(':foto', $foto_path);
        } else {
            $stmt = $db->prepare('UPDATE alunos SET matricula=:mat, nome=:nome, email=:email, telefone=:tel, endereco=:end WHERE id=:id');
        }
        
        $stmt->bindParam(':mat', $matricula);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':tel', $telefone);
        $stmt->bindParam(':end', $endereco);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Vincula um aluno a uma série (Mátricula no ano letivo)
     * Ignora se já estiver vinculado na MESMA série.
     */
    public static function vincularSerie($aluno_id, $serie_id) {
        $db = Database::getConnection();
        
        // Verifica se já existe para não dar erro de PK (aluno_id, serie_id)
        $stmtCheck = $db->prepare('SELECT 1 FROM aluno_serie WHERE aluno_id = :aid AND serie_id = :sid');
        $stmtCheck->bindParam(':aid', $aluno_id);
        $stmtCheck->bindParam(':sid', $serie_id);
        $stmtCheck->execute();
        if ($stmtCheck->fetchColumn()) return true;

        $stmt = $db->prepare('INSERT INTO aluno_serie (aluno_id, serie_id) VALUES (:aid, :sid)');
        $stmt->bindParam(':aid', $aluno_id);
        $stmt->bindParam(':sid', $serie_id);
        return $stmt->execute();
    }
}
