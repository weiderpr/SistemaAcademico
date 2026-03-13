<?php
namespace Models;

use Database;
use PDO;

class Instituicao {

    public static function getById($id) {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM instituicoes WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public static function update($id, $nome, $endereco, $cnpj, $logotipo_path = null) {
        $db = Database::getConnection();
        
        if ($logotipo_path) {
            $stmt = $db->prepare('UPDATE instituicoes SET nome = :nome, endereco = :endereco, cnpj = :cnpj, logotipo_path = :logotipo_path WHERE id = :id');
            $stmt->bindParam(':logotipo_path', $logotipo_path);
        } else {
            $stmt = $db->prepare('UPDATE instituicoes SET nome = :nome, endereco = :endereco, cnpj = :cnpj WHERE id = :id');
        }
        
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':endereco', $endereco);
        $stmt->bindParam(':cnpj', $cnpj);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
}
