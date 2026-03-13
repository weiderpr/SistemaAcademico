<?php
namespace Models;

use Database;
use PDO;

class Curso {

    public static function getAllByInstituicao($instituicao_id) {
        $db = Database::getConnection();
        // Inclui os nomes do coordenador e sub para exibir na listagem
        $stmt = $db->prepare('
            SELECT c.*, 
                   u1.nome as coordenador_nome, 
                   u2.nome as sub_coordenador_nome 
            FROM cursos c
            LEFT JOIN usuarios u1 ON c.coordenador_id = u1.id
            LEFT JOIN usuarios u2 ON c.sub_coordenador_id = u2.id
            WHERE c.instituicao_id = :instituicao_id
            ORDER BY c.nome ASC
        ');
        $stmt->bindParam(':instituicao_id', $instituicao_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getById($id, $instituicao_id) {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM cursos WHERE id = :id AND instituicao_id = :instituicao_id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':instituicao_id', $instituicao_id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public static function create($instituicao_id, $nome, $periodo, $bimestres, $nota_max, $nota_media, $coord_id, $sub_coord_id) {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            INSERT INTO cursos 
            (instituicao_id, nome, periodo_funcionamento, qtd_bimestres, nota_maxima, nota_media, coordenador_id, sub_coordenador_id) 
            VALUES (:instituicao_id, :nome, :periodo, :bimestres, :nota_max, :nota_media, :coord_id, :sub_coord_id)
        ');
        
        $coord_id = empty($coord_id) ? null : $coord_id;
        $sub_coord_id = empty($sub_coord_id) ? null : $sub_coord_id;

        $stmt->bindParam(':instituicao_id', $instituicao_id);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':periodo', $periodo);
        $stmt->bindParam(':bimestres', $bimestres);
        $stmt->bindParam(':nota_max', $nota_max);
        $stmt->bindParam(':nota_media', $nota_media);
        $stmt->bindParam(':coord_id', $coord_id);
        $stmt->bindParam(':sub_coord_id', $sub_coord_id);
        
        return $stmt->execute();
    }

    public static function update($id, $instituicao_id, $nome, $periodo, $bimestres, $nota_max, $nota_media, $coord_id, $sub_coord_id) {
        $db = Database::getConnection();
        $stmt = $db->prepare('
            UPDATE cursos SET 
                nome = :nome, 
                periodo_funcionamento = :periodo, 
                qtd_bimestres = :bimestres, 
                nota_maxima = :nota_max, 
                nota_media = :nota_media, 
                coordenador_id = :coord_id, 
                sub_coordenador_id = :sub_coord_id 
            WHERE id = :id AND instituicao_id = :instituicao_id
        ');
        
        $coord_id = empty($coord_id) ? null : $coord_id;
        $sub_coord_id = empty($sub_coord_id) ? null : $sub_coord_id;

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':instituicao_id', $instituicao_id);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':periodo', $periodo);
        $stmt->bindParam(':bimestres', $bimestres);
        $stmt->bindParam(':nota_max', $nota_max);
        $stmt->bindParam(':nota_media', $nota_media);
        $stmt->bindParam(':coord_id', $coord_id);
        $stmt->bindParam(':sub_coord_id', $sub_coord_id);
        
        return $stmt->execute();
    }
}
