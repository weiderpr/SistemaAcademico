<?php
namespace Models;

use Database;
use PDO;

class Serie {

    public static function getAllByInstituicao($instituicao_id) {
        $db = Database::getConnection();
        // JOIN com cursos para listar o nome do curso ao qual a série pertence
        $stmt = $db->prepare('
            SELECT s.*, c.nome as curso_nome 
            FROM series s
            JOIN cursos c ON s.curso_id = c.id
            WHERE s.instituicao_id = :instituicao_id
            ORDER BY s.ano DESC, c.nome ASC
        ');
        $stmt->bindParam(':instituicao_id', $instituicao_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getById($id, $instituicao_id) {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM series WHERE id = :id AND instituicao_id = :inst_id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':inst_id', $instituicao_id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public static function create($instituicao_id, $curso_id, $ano) {
        $db = Database::getConnection();
        $stmt = $db->prepare('INSERT INTO series (instituicao_id, curso_id, ano, status) VALUES (:inst, :curso, :ano, "aberta")');
        $stmt->bindParam(':inst', $instituicao_id);
        $stmt->bindParam(':curso', $curso_id);
        $stmt->bindParam(':ano', $ano);
        return $stmt->execute();
    }

    public static function changeStatus($id, $instituicao_id, $status) {
        $db = Database::getConnection();
        $stmt = $db->prepare('UPDATE series SET status = :status WHERE id = :id AND instituicao_id = :inst_id');
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':inst_id', $instituicao_id);
        return $stmt->execute();
    }
}
